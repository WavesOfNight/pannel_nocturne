#!/usr/bin/env bash
# =============================================================================
#  Nocturne — désinstallation (restaure le panel tel qu'il était avant le thème)
# -----------------------------------------------------------------------------
#  Usage :
#     sudo bash uninstall.sh                         # restaure l'état d'origine
#     sudo bash uninstall.sh --backup=/chemin.tar.gz # restaure une sauvegarde précise
#     sudo bash uninstall.sh --dir=/chemin           # panel ailleurs que /var/www/pterodactyl
#     sudo bash uninstall.sh --yes                   # aucune question
# =============================================================================
set -euo pipefail

PANEL_DIR="/var/www/pterodactyl"
BACKUP=""
ASSUME_YES=0

c_blue='\033[1;34m'; c_green='\033[1;32m'; c_yellow='\033[1;33m'; c_red='\033[1;31m'; c_off='\033[0m'
info() { printf "${c_blue}==>${c_off} %s\n" "$*"; }
ok()   { printf "${c_green} ✓${c_off} %s\n" "$*"; }
warn() { printf "${c_yellow} !${c_off} %s\n" "$*"; }
die()  { printf "${c_red} ✗ %s${c_off}\n" "$*" >&2; exit 1; }

for arg in "$@"; do
    case "$arg" in
        --backup=*) BACKUP="${arg#*=}" ;;
        --dir=*) PANEL_DIR="${arg#*=}" ;;
        --yes|-y) ASSUME_YES=1 ;;
        -h|--help) sed -n '3,10p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) die "Option inconnue : $arg (voir --help)" ;;
    esac
done

PANEL_DIR="${PANEL_DIR%/}"
BACKUP="${BACKUP:-$PANEL_DIR/storage/nocturne-backups/original.tar.gz}"
BLADE="$PANEL_DIR/resources/views/layouts/admin.blade.php"

[ "$(id -u)" -eq 0 ] || die "Lance ce script en root : sudo bash uninstall.sh"
[ -f "$PANEL_DIR/artisan" ] || die "Panel introuvable dans $PANEL_DIR (précise --dir=/chemin/du/panel)."
[ -f "$BACKUP" ] || die "Sauvegarde introuvable : $BACKUP"
tar -tzf "$BACKUP" >/dev/null 2>&1 || die "Sauvegarde illisible ou corrompue : $BACKUP"
tar -tzf "$BACKUP" | grep '^resources/scripts/' >/dev/null || die "Cette archive ne contient pas resources/scripts : abandon."

info "Restauration depuis : $BACKUP"
if [ "$ASSUME_YES" -ne 1 ]; then
    read -r -p "Remplacer les fichiers du thème par cette sauvegarde ? [o/N] " answer || true
    case "$answer" in o|O|oui|Oui|y|Y|yes) ;; *) die "Annulé." ;; esac
fi

# Sauvegarde de sécurité de l'état actuel (avec thème), au cas où.
STAMP="$(date +%Y%m%d-%H%M%S)"
CURRENT_PATHS=(resources/scripts resources/views/layouts/admin.blade.php tailwind.config.js public/assets public/themes/pterodactyl/css)
[ -d "$PANEL_DIR/public/nocturne" ] && CURRENT_PATHS+=(public/nocturne)
tar -czf "$PANEL_DIR/storage/nocturne-backups/before-uninstall-$STAMP.tar.gz" -C "$PANEL_DIR" "${CURRENT_PATHS[@]}"
ok "État actuel sauvegardé : storage/nocturne-backups/before-uninstall-$STAMP.tar.gz"

rm -rf "$PANEL_DIR/resources/scripts"
find "$PANEL_DIR/public/assets" -maxdepth 1 -type f \
    \( -name '*.js' -o -name '*.map' -o -name '*.woff' -o -name '*.woff2' -o -name '*.LICENSE.txt' -o -name 'manifest.json' \) -delete
rm -f "$PANEL_DIR/public/themes/pterodactyl/css/nocturne-admin.css"
rm -rf "$PANEL_DIR/public/nocturne"
tar -xzf "$BACKUP" -C "$PANEL_DIR"
if grep -q 'nocturne-admin\.css' "$BLADE"; then
    sed -i '/nocturne-admin\.css/d' "$BLADE"
fi
ok "Fichiers d'origine restaurés."

OWNER="$(stat -c '%U:%G' "$PANEL_DIR/public/index.php" 2>/dev/null || echo 'www-data:www-data')"
chown -R "$OWNER" "$PANEL_DIR/resources/scripts" "$PANEL_DIR/public/assets" \
    "$PANEL_DIR/public/themes/pterodactyl/css" "$PANEL_DIR/tailwind.config.js" "$BLADE" 2>/dev/null || true

if command -v php >/dev/null 2>&1; then
    (cd "$PANEL_DIR" && php artisan view:clear >/dev/null && php artisan config:clear >/dev/null) \
        && ok "Caches Laravel vidés." || warn "Pense à lancer : php artisan view:clear"
fi

printf "\n${c_green}  Thème Nocturne désinstallé.${c_off} Recharge le panel avec Ctrl+F5.\n\n"
