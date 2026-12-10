#!/usr/bin/env bash
# =============================================================================
#  Nocturne Boutique — désinstallation
# -----------------------------------------------------------------------------
#  Usage :
#     sudo bash boutique/uninstall.sh                      # retire la boutique, garde les données
#     sudo bash boutique/uninstall.sh --supprimer-donnees  # efface aussi offres, abonnements, réglages
#     sudo bash boutique/uninstall.sh --garder-favicon     # ne remet pas la favicon d'origine
#     sudo bash boutique/uninstall.sh --dir=/chemin --yes
# =============================================================================
set -euo pipefail

PANEL_DIR="/var/www/pterodactyl"
ASSUME_YES=0
SUPPRIMER_DONNEES=0
GARDER_FAVICON=0

c_blue='\033[1;34m'; c_green='\033[1;32m'; c_yellow='\033[1;33m'; c_red='\033[1;31m'; c_off='\033[0m'
info() { printf "${c_blue}==>${c_off} %s\n" "$*"; }
ok()   { printf "${c_green} ✓${c_off} %s\n" "$*"; }
warn() { printf "${c_yellow} !${c_off} %s\n" "$*"; }
die()  { printf "${c_red} ✗ %s${c_off}\n" "$*" >&2; exit 1; }

for arg in "$@"; do
    case "$arg" in
        --yes|-y) ASSUME_YES=1 ;;
        --dir=*) PANEL_DIR="${arg#*=}" ;;
        --supprimer-donnees) SUPPRIMER_DONNEES=1 ;;
        --garder-favicon) GARDER_FAVICON=1 ;;
        -h|--help) sed -n '3,10p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) die "Option inconnue : $arg (voir --help)" ;;
    esac
done

PANEL_DIR="${PANEL_DIR%/}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
OUTILS="$SCRIPT_DIR/outils.php"
BACKUP_DIR="$PANEL_DIR/storage/nocturne-backups"
LISTE="$BACKUP_DIR/boutique-fichiers.txt"
FAVICONS_ORIGINE="$BACKUP_DIR/favicons-origine"

confirm() {
    [ "$ASSUME_YES" -eq 1 ] && return 0
    local answer
    read -r -p "$1 [o/N] " answer || true
    case "$answer" in o|O|oui|Oui|y|Y|yes) return 0 ;; *) return 1 ;; esac
}

artisan() { (cd "$PANEL_DIR" && php artisan "$@"); }

printf "\n${c_blue}  Nocturne Boutique${c_off} — désinstallation\n\n"

[ "$(id -u)" -eq 0 ] || die "Lance ce script en root : sudo bash boutique/uninstall.sh"
[ -f "$PANEL_DIR/artisan" ] || die "Panel introuvable dans $PANEL_DIR (précise --dir=/chemin/du/panel)."
[ -f "$OUTILS" ] || die "outils.php doit se trouver à côté de uninstall.sh."

INSTALLEE=0
grep -q 'Pterodactyl\\Boutique\\BoutiqueServiceProvider' "$PANEL_DIR/config/app.php" && INSTALLEE=1
[ "$INSTALLEE" -eq 1 ] || [ -d "$PANEL_DIR/app/Boutique" ] || die "La boutique n'est pas installée dans $PANEL_DIR."

# Abonnements encore prélevés chez Stripe / PayPal : ils ne s'arrêtent pas tout seuls.
EN_COURS="$(php "$OUTILS" abonnements-en-cours "$PANEL_DIR" 2>/dev/null | tail -n1 | tr -d '[:space:]' || true)"
case "$EN_COURS" in
    0) ok "Aucun abonnement en cours de prélèvement." ;;
    ''|*[!0-9]*)
        warn "Impossible de compter les abonnements en cours (base de données inaccessible ?)."
        warn "Ceux qui sont actifs continueront d'être prélevés chez Stripe / PayPal : vérifie leurs tableaux de bord."
        ;;
    *)
        warn "Abonnements encore actifs : $EN_COURS."
        warn "Ils continueront d'être prélevés chez Stripe / PayPal : résilie-les depuis leurs tableaux de bord"
        warn "(ou depuis Admin → Boutique → Abonnements AVANT de désinstaller)."
        ;;
esac
if [ "$SUPPRIMER_DONNEES" -eq 1 ]; then
    warn "Les offres, abonnements, paiements et réglages de la boutique seront DÉFINITIVEMENT effacés."
    warn "Les serveurs des clients, eux, ne sont pas supprimés."
fi
confirm "Désinstaller la boutique de $PANEL_DIR ?" || die "Désinstallation annulée."

# --- Données (avant de retirer le code) -------------------------------------
if [ "$SUPPRIMER_DONNEES" -eq 1 ]; then
    info "Suppression des données de la boutique…"
    php "$OUTILS" supprimer-donnees "$PANEL_DIR"
fi

# --- Retrait de Laravel ------------------------------------------------------
set +e
php "$OUTILS" fournisseur-retirer "$PANEL_DIR"
CODE=$?
set -e
case "$CODE" in
    0) ok "Boutique retirée de config/app.php." ;;
    10) ok "Boutique déjà absente de config/app.php." ;;
    *) die "Impossible de modifier config/app.php." ;;
esac
CONFIG_EN_CACHE=0
[ -f "$PANEL_DIR/bootstrap/cache/config.php" ] && CONFIG_EN_CACHE=1
artisan config:clear >/dev/null
artisan route:clear >/dev/null

# --- Favicon -----------------------------------------------------------------
if [ "$GARDER_FAVICON" -eq 0 ] && [ -d "$FAVICONS_ORIGINE" ] && [ -n "$(ls -A "$FAVICONS_ORIGINE" 2>/dev/null)" ]; then
    cp -f "$FAVICONS_ORIGINE"/* "$PANEL_DIR/public/favicons/"
    ok "Favicon d'origine restaurée."
fi

# --- Fichiers ----------------------------------------------------------------
info "Suppression des fichiers de la boutique…"
if [ -f "$LISTE" ]; then
    while IFS= read -r fichier; do
        case "$fichier" in
            database/migrations/*) [ "$SUPPRIMER_DONNEES" -eq 1 ] || continue ;;
        esac
        [ -n "$fichier" ] && rm -f "$PANEL_DIR/$fichier"
    done < "$LISTE"
fi
rm -rf "$PANEL_DIR/app/Boutique" "$PANEL_DIR/resources/views/boutique" "$PANEL_DIR/public/nocturne/boutique" \
    "$PANEL_DIR/storage/framework/boutique-vues"
rm -f "$PANEL_DIR/routes/boutique.php"
[ "$SUPPRIMER_DONNEES" -eq 1 ] && rm -f "$PANEL_DIR/database/migrations/2026_12_10_000000_creer_tables_boutique.php"
rm -f "$LISTE"
ok "Fichiers supprimés."

artisan view:clear >/dev/null
if [ "$CONFIG_EN_CACHE" -eq 1 ]; then
    artisan config:cache >/dev/null && ok "Cache de configuration régénéré."
fi
artisan queue:restart >/dev/null 2>&1 || true

printf "\n${c_green}La boutique a été désinstallée.${c_off}\n"
if [ "$SUPPRIMER_DONNEES" -eq 0 ]; then
    printf "  Les offres, abonnements et réglages sont conservés en base : une réinstallation les retrouvera.\n"
    printf "  Pour tout effacer : sudo bash boutique/uninstall.sh --supprimer-donnees\n"
fi
printf "\n"
