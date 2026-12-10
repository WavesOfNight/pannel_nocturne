#!/usr/bin/env bash
# =============================================================================
#  Nocturne — patch de traduction française pour Pterodactyl Panel 1.15.x
# -----------------------------------------------------------------------------
#  Usage :
#     sudo bash install.sh                  # installe la traduction (pose 1 ou 2 questions)
#     sudo bash install.sh --yes            # aucune question : tout passe en français
#     sudo bash install.sh --dir=/chemin    # panel ailleurs que /var/www/pterodactyl
#     sudo bash install.sh --garder-langue  # ne change ni la langue par défaut ni les comptes
#     sudo bash install.sh --build          # recompile ensuite les assets (yarn)
# =============================================================================
set -euo pipefail

PANEL_DIR="/var/www/pterodactyl"
ASSUME_YES=0
SET_LOCALE=1
BUILD=0
PATCH_VERSION="1.0.2"
TARGET_PANEL="1.15"

# Marque du pied de page de l'administration : garde les mêmes valeurs que dans
# l'installateur du thème (admin.blade.php est remplacé par sa version française).
BRAND_NAME="Sata"
BRAND_URL="https://sata-system.com"

c_blue='\033[1;34m'; c_green='\033[1;32m'; c_yellow='\033[1;33m'; c_red='\033[1;31m'; c_off='\033[0m'
info() { printf "${c_blue}==>${c_off} %s\n" "$*"; }
ok()   { printf "${c_green} ✓${c_off} %s\n" "$*"; }
warn() { printf "${c_yellow} !${c_off} %s\n" "$*"; }
die()  { printf "${c_red} ✗ %s${c_off}\n" "$*" >&2; exit 1; }

for arg in "$@"; do
    case "$arg" in
        --yes|-y) ASSUME_YES=1 ;;
        --dir=*) PANEL_DIR="${arg#*=}" ;;
        --garder-langue) SET_LOCALE=0 ;;
        --build) BUILD=1 ;;
        -h|--help) sed -n '3,11p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) die "Option inconnue : $arg (voir --help)" ;;
    esac
done

PANEL_DIR="${PANEL_DIR%/}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SRC="$SCRIPT_DIR/panel"
CONTROLE="$SCRIPT_DIR/controle.txt"
BLADE="$PANEL_DIR/resources/views/layouts/admin.blade.php"
BACKUP_DIR="$PANEL_DIR/storage/nocturne-backups"
STATE="$BACKUP_DIR/fr-etat.txt"

confirm() {
    [ "$ASSUME_YES" -eq 1 ] && return 0
    local answer
    read -r -p "$1 [o/N] " answer || true
    case "$answer" in o|O|oui|Oui|y|Y|yes) return 0 ;; *) return 1 ;; esac
}

# Mémorise une valeur pour la désinstallation (seulement la première fois).
state_set() {
    grep -q "^$1=" "$STATE" 2>/dev/null || printf '%s=%q\n' "$1" "$2" >> "$STATE"
}

HAS_PHP=0
command -v php >/dev/null 2>&1 && HAS_PHP=1
artisan() { (cd "$PANEL_DIR" && php artisan "$@"); }

printf "\n${c_blue}  Nocturne — traduction française ${PATCH_VERSION}${c_off}\n\n"

# --- Vérifications -----------------------------------------------------------
[ "$(id -u)" -eq 0 ] || die "Lance ce script en root : sudo bash install.sh"
[ -f "$PANEL_DIR/artisan" ] || die "Panel introuvable dans $PANEL_DIR (précise --dir=/chemin/du/panel)."
[ -d "$SRC/resources" ] && [ -f "$CONTROLE" ] || die "Les fichiers 'panel/' et 'controle.txt' doivent se trouver à côté de install.sh."
[ -f "$BLADE" ] || die "Fichier introuvable : $BLADE"
command -v sha256sum >/dev/null 2>&1 || die "La commande sha256sum est requise (paquet coreutils)."
if [ ! -d "$PANEL_DIR/resources/scripts/nocturne" ] || ! grep -q "nocturne-admin.css" "$BLADE"; then
    die "Le thème Nocturne doit être installé avant la traduction : sudo bash ../install.sh"
fi

PANEL_VERSION="$(sed -n "s/.*'version' *=> *'\([^']*\)'.*/\1/p" "$PANEL_DIR/config/app.php" 2>/dev/null | head -n1 || true)"
PANEL_VERSION="${PANEL_VERSION:-inconnue}"
info "Panel détecté : $PANEL_DIR (version $PANEL_VERSION)"
case "$PANEL_VERSION" in
    "$TARGET_PANEL".*) ok "Version compatible." ;;
    *)
        warn "Cette traduction est faite pour Pterodactyl $TARGET_PANEL.x (testée sur 1.15.3)."
        confirm "Continuer quand même ?" || die "Installation annulée."
        ;;
esac

# --- Contrôle des fichiers qui vont être remplacés ---------------------------
TOTAL=0; VERIFIABLES=0; DEJA=0; DIFFERENTS=()
while read -r before after path; do
    [ -n "${path:-}" ] || continue
    TOTAL=$((TOTAL + 1))
    # admin.blade.php est modifié par le thème (CSS, pied de page) : pas d'empreinte fixe.
    [ "$before" = "*" ] && continue
    VERIFIABLES=$((VERIFIABLES + 1))
    target="$PANEL_DIR/$path"
    if [ ! -f "$target" ]; then
        [ "$before" = "-" ] || DIFFERENTS+=("$path (absent)")
        continue
    fi
    current="$(sha256sum "$target" | cut -d' ' -f1)"
    if [ "$current" = "$after" ]; then
        DEJA=$((DEJA + 1))
    elif [ "$current" != "$before" ]; then
        DIFFERENTS+=("$path")
    fi
done < "$CONTROLE"

if [ "$DEJA" -eq "$VERIFIABLES" ]; then
    ok "Les $TOTAL fichiers sont déjà traduits : mise à jour des assets et de la langue seulement."
elif [ "${#DIFFERENTS[@]}" -gt 0 ]; then
    warn "${#DIFFERENTS[@]} fichier(s) ne correspondent pas à Pterodactyl 1.15.3 + Nocturne :"
    printf '     %s\n' "${DIFFERENTS[@]:0:15}"
    [ "${#DIFFERENTS[@]}" -gt 15 ] && printf '     … et %d autre(s)\n' "$(( ${#DIFFERENTS[@]} - 15 ))"
    warn "Ils seront remplacés par leur version française (une sauvegarde est faite avant)."
    warn "Si ces fichiers ont été modifiés à la main, ces modifications seront perdues."
    confirm "Continuer ?" || die "Installation annulée : aucun fichier n'a été modifié."
else
    ok "Les $TOTAL fichiers à traduire sont bien ceux de Pterodactyl 1.15.3 + Nocturne."
fi

# --- Sauvegarde --------------------------------------------------------------
STAMP="$(date +%Y%m%d-%H%M%S)"
mkdir -p "$BACKUP_DIR"
LIST="$(mktemp)"
NEW_LIST="$(mktemp)"
trap 'rm -f "$LIST" "$NEW_LIST"' EXIT
while read -r _ _ path; do
    [ -n "${path:-}" ] || continue
    if [ -e "$PANEL_DIR/$path" ]; then echo "$path" >> "$LIST"; else echo "$path" >> "$NEW_LIST"; fi
done < "$CONTROLE"
echo "public/assets" >> "$LIST"
info "Sauvegarde des fichiers actuels…"
tar -czf "$BACKUP_DIR/fr-backup-$STAMP.tar.gz" -C "$PANEL_DIR" -T "$LIST"
ok "Sauvegarde : $BACKUP_DIR/fr-backup-$STAMP.tar.gz"
if [ ! -f "$BACKUP_DIR/fr-original.tar.gz" ]; then
    # Première installation : on garde l'état anglais comme référence pour uninstall.sh.
    cp -f "$BACKUP_DIR/fr-backup-$STAMP.tar.gz" "$BACKUP_DIR/fr-original.tar.gz"
    cp -f "$NEW_LIST" "$BACKUP_DIR/fr-nouveaux-fichiers.txt"
    ok "État d'origine conservé : $BACKUP_DIR/fr-original.tar.gz"
fi

# --- Copie des fichiers ------------------------------------------------------
info "Remplacement des assets compilés…"
find "$PANEL_DIR/public/assets" -maxdepth 1 -type f \
    \( -name '*.js' -o -name '*.map' -o -name '*.woff' -o -name '*.woff2' -o -name '*.LICENSE.txt' -o -name 'manifest.json' \) -delete
info "Copie des fichiers traduits…"
cp -R "$SRC/." "$PANEL_DIR/"
ok "$TOTAL fichiers traduits en place."

# --- Thème admin (admin.blade.php vient d'être remplacé par sa version française) ---
ADMIN_LINE="{!! Theme::css('css/nocturne-admin.css?t={cache-version}') !!}"
if grep -q "nocturne-admin.css" "$BLADE"; then
    ok "Thème admin déjà actif."
elif grep -q "css/pterodactyl.css" "$BLADE"; then
    sed -i "/css\/pterodactyl\.css/a\\            ${ADMIN_LINE}" "$BLADE"
    ok "Thème admin réactivé (admin.blade.php)."
else
    warn "Ligne pterodactyl.css introuvable : ajoute dans le <head> de admin.blade.php : $ADMIN_LINE"
fi
if grep -q 'href="https://pterodactyl.io/">Pterodactyl Software</a>' "$BLADE"; then
    BRAND_URL_SED="${BRAND_URL//&/\\&}"
    BRAND_NAME_SED="${BRAND_NAME//&/\\&}"
    sed -i \
        -e 's|Copyright &copy; 2015 - {{|Copyright \&copy; {{|' \
        -e "s|<a href=\"https://pterodactyl.io/\">Pterodactyl Software</a>|<a href=\"${BRAND_URL_SED}\" target=\"_blank\" rel=\"noopener\">${BRAND_NAME_SED}</a>|" \
        "$BLADE"
    ok "Pied de page de l'admin : ${BRAND_NAME} (${BRAND_URL})."
fi

# --- Langue par défaut du panel ----------------------------------------------
if [ "$SET_LOCALE" -eq 1 ]; then
    ENV_FILE="$PANEL_DIR/.env"
    if [ -f "$ENV_FILE" ]; then
        state_set PREV_APP_LOCALE "$(sed -n 's/^APP_LOCALE=//p' "$ENV_FILE" | head -n1)"
        if grep -q '^APP_LOCALE=' "$ENV_FILE"; then
            sed -i 's/^APP_LOCALE=.*/APP_LOCALE=fr/' "$ENV_FILE"
        else
            printf '\nAPP_LOCALE=fr\n' >> "$ENV_FILE"
        fi
        ok "Langue par défaut : français (APP_LOCALE=fr dans .env)."
    else
        warn "Fichier .env introuvable : règle la langue dans Admin → Paramètres → Langue par défaut."
    fi

    if [ "$HAS_PHP" -eq 1 ]; then
        # Le réglage enregistré depuis Admin → Paramètres a priorité sur le .env : on le met aussi à jour.
        OUT="$(artisan tinker --execute="\$s = app(\Pterodactyl\Contracts\Repository\SettingsRepositoryInterface::class); echo 'AVANT=' . \$s->get('settings::app:locale', '') . PHP_EOL; \$s->set('settings::app:locale', 'fr');" 2>&1)" \
            && { state_set PREV_DB_LOCALE "$(printf '%s\n' "$OUT" | sed -n 's/^AVANT=//p' | head -n1)"; ok "Réglage « Langue par défaut » du panel : français."; } \
            || warn "Impossible de modifier le réglage en base : choisis Français dans Admin → Paramètres."

        if confirm "Passer aussi tous les comptes existants en français ? (sinon chacun garde l'anglais)"; then
            OUT="$(artisan tinker --execute="echo 'COMPTES=' . \Pterodactyl\Models\User::query()->where('language', '!=', 'fr')->update(['language' => 'fr']) . PHP_EOL;" 2>&1)" \
                && { state_set USERS_FR 1; ok "Comptes passés en français : $(printf '%s\n' "$OUT" | sed -n 's/^COMPTES=//p' | head -n1)."; } \
                || warn "Impossible de modifier les comptes : chaque utilisateur peut être passé en français depuis Admin → Utilisateurs."
        fi
    else
        warn "PHP introuvable : choisis Français dans Admin → Paramètres → Langue par défaut."
    fi
fi

# --- Compilation (optionnelle) ----------------------------------------------
if [ "$BUILD" -eq 1 ]; then
    info "Compilation des assets (peut prendre quelques minutes)…"
    command -v node >/dev/null 2>&1 || die "Node.js est requis pour --build (version 22 ou plus)."
    command -v yarn >/dev/null 2>&1 || die "yarn est requis pour --build : npm i -g yarn"
    (cd "$PANEL_DIR" && yarn install --frozen-lockfile && yarn build:production) \
        || die "La compilation a échoué. Les assets précompilés en français restent en place : le panel fonctionne quand même."
    ok "Assets recompilés."
fi

# --- Permissions & caches ----------------------------------------------------
OWNER="$(stat -c '%U:%G' "$PANEL_DIR/public/index.php" 2>/dev/null || echo 'www-data:www-data')"
while read -r _ _ path; do
    [ -n "${path:-}" ] && chown "$OWNER" "$PANEL_DIR/$path" 2>/dev/null || true
done < "$CONTROLE"
chown -R "$OWNER" "$PANEL_DIR/public/assets" "$PANEL_DIR/resources/lang/fr" \
    "$PANEL_DIR/storage/logs" "$PANEL_DIR/storage/framework" "$PANEL_DIR/bootstrap/cache" 2>/dev/null || true
ok "Propriétaire des fichiers : $OWNER"

if [ "$HAS_PHP" -eq 1 ]; then
    artisan view:clear >/dev/null && artisan config:clear >/dev/null && ok "Caches Laravel vidés." \
        || warn "Pense à lancer : php artisan view:clear && php artisan config:clear"
    artisan queue:restart >/dev/null 2>&1 && ok "Worker de file d'attente redémarré (e-mails en français)." || true
else
    warn "PHP introuvable dans le PATH : lance 'php artisan view:clear && php artisan config:clear' dans $PANEL_DIR."
fi

printf "\n${c_green}  Le panel est en français !${c_off}\n"
printf "  Recharge-le avec Ctrl+F5 (vide le cache du navigateur).\n"
printf "  Désinstaller la traduction : sudo bash uninstall.sh\n\n"
