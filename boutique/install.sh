#!/usr/bin/env bash
# =============================================================================
#  Nocturne Boutique — page d'accueil, inscription et abonnements (Stripe, PayPal)
# -----------------------------------------------------------------------------
#  Usage :
#     sudo bash boutique/install.sh                 # installe ou met à jour
#     sudo bash boutique/install.sh --dir=/chemin   # panel ailleurs que /var/www/pterodactyl
#     sudo bash boutique/install.sh --yes           # aucune question
# =============================================================================
set -euo pipefail

PANEL_DIR="/var/www/pterodactyl"
ASSUME_YES=0
BOUTIQUE_VERSION="1.0.0"
TARGET_PANEL="1.15"
MIGRATION="database/migrations/2026_12_10_000000_creer_tables_boutique.php"

c_blue='\033[1;34m'; c_green='\033[1;32m'; c_yellow='\033[1;33m'; c_red='\033[1;31m'; c_off='\033[0m'
info() { printf "${c_blue}==>${c_off} %s\n" "$*"; }
ok()   { printf "${c_green} ✓${c_off} %s\n" "$*"; }
warn() { printf "${c_yellow} !${c_off} %s\n" "$*"; }
die()  { printf "${c_red} ✗ %s${c_off}\n" "$*" >&2; exit 1; }

for arg in "$@"; do
    case "$arg" in
        --yes|-y) ASSUME_YES=1 ;;
        --dir=*) PANEL_DIR="${arg#*=}" ;;
        -h|--help) sed -n '3,9p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) die "Option inconnue : $arg (voir --help)" ;;
    esac
done

PANEL_DIR="${PANEL_DIR%/}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SRC="$SCRIPT_DIR/panel"
OUTILS="$SCRIPT_DIR/outils.php"
BACKUP_DIR="$PANEL_DIR/storage/nocturne-backups"
LISTE="$BACKUP_DIR/boutique-fichiers.txt"

confirm() {
    [ "$ASSUME_YES" -eq 1 ] && return 0
    local answer
    read -r -p "$1 [o/N] " answer || true
    case "$answer" in o|O|oui|Oui|y|Y|yes) return 0 ;; *) return 1 ;; esac
}

artisan() { (cd "$PANEL_DIR" && php artisan "$@"); }

printf "\n${c_blue}  Nocturne Boutique ${BOUTIQUE_VERSION}${c_off} — accueil, inscription et abonnements\n\n"

# --- Vérifications -----------------------------------------------------------
[ "$(id -u)" -eq 0 ] || die "Lance ce script en root : sudo bash boutique/install.sh"
[ -f "$PANEL_DIR/artisan" ] || die "Panel introuvable dans $PANEL_DIR (précise --dir=/chemin/du/panel)."
[ -f "$SRC/app/Boutique/BoutiqueServiceProvider.php" ] || die "Le dossier 'panel/' de la boutique doit se trouver à côté de install.sh."
command -v php >/dev/null 2>&1 || die "PHP est introuvable."
php -r 'exit(version_compare(PHP_VERSION, "8.2.0", ">=") ? 0 : 1);' || die "PHP 8.2 ou plus récent est nécessaire (version actuelle : $(php -r 'echo PHP_VERSION;'))."

PANEL_VERSION="$(sed -n "s/.*'version' *=> *'\([^']*\)'.*/\1/p" "$PANEL_DIR/config/app.php" 2>/dev/null | head -n1 || true)"
PANEL_VERSION="${PANEL_VERSION:-inconnue}"
info "Panel détecté : $PANEL_DIR (version $PANEL_VERSION)"
case "$PANEL_VERSION" in
    "$TARGET_PANEL".*) ok "Version compatible." ;;
    *)
        warn "La boutique est conçue pour Pterodactyl $TARGET_PANEL.x (testée sur 1.15.3)."
        confirm "Continuer quand même ?" || die "Installation annulée."
        ;;
esac

if [ -f "$PANEL_DIR/public/nocturne/logo.png" ]; then
    ok "Thème Nocturne détecté."
else
    warn "Thème Nocturne non détecté : la boutique fonctionne, mais les liens « Boutique » et « Créer un compte » du panel viennent du thème."
fi
php -m 2>/dev/null | grep -qi '^gd$' && ok "Extension PHP GD présente (changement de favicon)." \
    || warn "Extension PHP GD absente : le changement de favicon ne marchera pas (apt install php8.3-gd)."

DEJA=0
grep -q 'Pterodactyl\\Boutique\\BoutiqueServiceProvider' "$PANEL_DIR/config/app.php" && DEJA=1
if [ "$DEJA" -eq 1 ]; then
    info "Boutique déjà installée : mise à jour des fichiers (les offres, abonnements et réglages sont conservés)."
fi
confirm "Installer Nocturne Boutique ${BOUTIQUE_VERSION} dans $PANEL_DIR ?" || die "Installation annulée."

OWNER="$(stat -c '%U:%G' "$PANEL_DIR/public/index.php" 2>/dev/null || echo 'www-data:www-data')"
mkdir -p "$BACKUP_DIR"

# --- Sauvegarde --------------------------------------------------------------
STAMP="$(date +%Y%m%d-%H%M%S)"
info "Sauvegarde de config/app.php et des favicons…"
tar -czf "$BACKUP_DIR/boutique-avant-installation-$STAMP.tar.gz" -C "$PANEL_DIR" config/app.php public/favicons
ok "Sauvegarde : $BACKUP_DIR/boutique-avant-installation-$STAMP.tar.gz"

# En cas d'échec à partir d'ici, config/app.php est remis en état pour ne pas casser le panel.
cp -f "$PANEL_DIR/config/app.php" "$BACKUP_DIR/.boutique-app.php.tmp"
TERMINE=0
restaurer() {
    [ "$TERMINE" -eq 1 ] && return 0
    if [ -f "$BACKUP_DIR/.boutique-app.php.tmp" ]; then
        cp -f "$BACKUP_DIR/.boutique-app.php.tmp" "$PANEL_DIR/config/app.php"
        rm -f "$BACKUP_DIR/.boutique-app.php.tmp"
        (cd "$PANEL_DIR" && php artisan config:clear >/dev/null 2>&1) || true
        warn "Installation interrompue : config/app.php a été remis dans son état d'origine."
    fi
}
trap restaurer EXIT

# --- Copie des fichiers ------------------------------------------------------
info "Copie des fichiers de la boutique…"
(cd "$SRC" && find . -type f | sed 's|^\./||' | sort) > "$LISTE.nouveau"
if [ -f "$LISTE" ]; then
    # Fichiers d'une version précédente qui n'existent plus : retirés.
    comm -23 <(sort "$LISTE") "$LISTE.nouveau" | while IFS= read -r ancien; do
        case "$ancien" in
            app/Boutique/*|resources/views/boutique/*|public/nocturne/boutique/*|routes/boutique.php) rm -f "$PANEL_DIR/$ancien" ;;
        esac
    done
fi
cp -R "$SRC/." "$PANEL_DIR/"
mv -f "$LISTE.nouveau" "$LISTE"
ok "$(wc -l < "$LISTE") fichiers en place."

# --- Déclaration dans Laravel ------------------------------------------------
set +e
php "$OUTILS" fournisseur-ajouter "$PANEL_DIR"
CODE=$?
set -e
case "$CODE" in
    0) ok "Boutique déclarée dans config/app.php." ;;
    10) ok "Boutique déjà déclarée dans config/app.php." ;;
    3) die "Ligne « ViewComposerServiceProvider » introuvable dans config/app.php : ajoute à la main « Pterodactyl\\Boutique\\BoutiqueServiceProvider::class, » dans la liste 'providers'." ;;
    *) die "Impossible de modifier config/app.php." ;;
esac
php -l "$PANEL_DIR/config/app.php" >/dev/null || die "config/app.php n'est plus valide."

if ! (cd "$PANEL_DIR" && php -r 'require "vendor/autoload.php"; exit(class_exists("Pterodactyl\\Boutique\\BoutiqueServiceProvider") ? 0 : 1);'); then
    info "Mise à jour de l'autoload de Composer…"
    command -v composer >/dev/null 2>&1 || die "Les classes de la boutique ne sont pas chargées et Composer est introuvable : lance « composer dump-autoload -o » dans $PANEL_DIR."
    (cd "$PANEL_DIR" && COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload --optimize --no-interaction --quiet)
fi

# --- Base de données ---------------------------------------------------------
CONFIG_EN_CACHE=0
[ -f "$PANEL_DIR/bootstrap/cache/config.php" ] && CONFIG_EN_CACHE=1
artisan config:clear >/dev/null
info "Création des tables de la boutique…"
artisan migrate --force --path="$MIGRATION"
ok "Base de données prête."

# --- Caches et file d'attente ------------------------------------------------
artisan view:clear >/dev/null
artisan route:clear >/dev/null
if [ "$CONFIG_EN_CACHE" -eq 1 ]; then
    artisan config:cache >/dev/null && ok "Cache de configuration régénéré."
fi
artisan queue:restart >/dev/null 2>&1 || true
ok "Caches vidés, file d'attente relancée (les e-mails utilisent le nouveau code)."

TERMINE=1
rm -f "$BACKUP_DIR/.boutique-app.php.tmp"

chown -R "$OWNER" "$PANEL_DIR/app/Boutique" "$PANEL_DIR/resources/views/boutique" "$PANEL_DIR/public/nocturne/boutique" \
    "$PANEL_DIR/public/favicons" "$PANEL_DIR/routes/boutique.php" "$PANEL_DIR/$MIGRATION" "$BACKUP_DIR" 2>/dev/null || true
chown -R "$OWNER" "$PANEL_DIR/storage/framework" 2>/dev/null || true
ok "Droits des fichiers : $OWNER"

# --- Vérifications de fonctionnement ----------------------------------------
if crontab -l -u root 2>/dev/null | grep -q 'schedule:run' || crontab -l -u "${OWNER%%:*}" 2>/dev/null | grep -q 'schedule:run' || grep -rqs 'schedule:run' /etc/cron.d /etc/crontab; then
    ok "Tâche planifiée du panel (schedule:run) trouvée."
else
    warn "Tâche planifiée introuvable : sans elle, les serveurs impayés ne sont jamais suspendus."
    warn "Ajoute-la avec « crontab -e » : * * * * * php $PANEL_DIR/artisan schedule:run >> /dev/null 2>&1"
fi
if command -v systemctl >/dev/null 2>&1; then
    if systemctl is-active --quiet pteroq 2>/dev/null; then
        ok "File d'attente (pteroq) active : les e-mails partiront."
    else
        warn "Le service pteroq ne tourne pas : les e-mails ne partiront pas (systemctl enable --now pteroq)."
    fi
fi

APP_URL="$(sed -n 's/^APP_URL=//p' "$PANEL_DIR/.env" 2>/dev/null | tr -d '"' | head -n1)"
APP_URL="${APP_URL%/}"
APP_URL="${APP_URL:-https://ton-panel}"

printf "\n${c_green}Nocturne Boutique ${BOUTIQUE_VERSION} est installée.${c_off}\n\n"
printf "  Accueil public     : %s/\n" "$APP_URL"
printf "  Boutique           : %s/boutique\n" "$APP_URL"
printf "  Inscription        : %s/inscription\n" "$APP_URL"
printf "  Administration     : %s/admin/boutique\n\n" "$APP_URL"
printf "  À faire maintenant :\n"
printf "   1. Admin → Boutique → Réglages : colle tes clés Stripe et/ou PayPal.\n"
printf "   2. Crée les webhooks chez les fournisseurs :\n"
printf "        Stripe : %s/boutique/webhook/stripe\n" "$APP_URL"
printf "        PayPal : %s/boutique/webhook/paypal\n" "$APP_URL"
printf "   3. Admin → Boutique → Offres : crée tes offres (ressources, jeux, prix).\n"
printf "   4. Vérifie l'envoi des e-mails : Admin → Paramètres → E-mail.\n\n"
