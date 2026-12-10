#!/usr/bin/env bash
# =============================================================================
#  Nocturne — installateur du thème pour Pterodactyl Panel 1.15.x
# -----------------------------------------------------------------------------
#  Usage :
#     sudo bash install.sh                 # installe avec les assets précompilés
#     sudo bash install.sh --build         # installe puis recompile (yarn)
#     sudo bash install.sh --dir=/chemin   # panel ailleurs que /var/www/pterodactyl
#     sudo bash install.sh --yes           # aucune question (installation auto)
# =============================================================================
set -euo pipefail

PANEL_DIR="/var/www/pterodactyl"
BUILD=0
ASSUME_YES=0
THEME_VERSION="1.1.0"
TARGET_PANEL="1.15"

# Marque affichée dans le pied de page de l'administration (lien cliquable).
BRAND_NAME="Sata"
BRAND_URL="https://sata-system.com"

c_blue='\033[1;34m'; c_green='\033[1;32m'; c_yellow='\033[1;33m'; c_red='\033[1;31m'; c_off='\033[0m'
info() { printf "${c_blue}==>${c_off} %s\n" "$*"; }
ok()   { printf "${c_green} ✓${c_off} %s\n" "$*"; }
warn() { printf "${c_yellow} !${c_off} %s\n" "$*"; }
die()  { printf "${c_red} ✗ %s${c_off}\n" "$*" >&2; exit 1; }

usage() {
    sed -n '3,10p' "$0" | sed 's/^# \{0,1\}//'
}

for arg in "$@"; do
    case "$arg" in
        --build) BUILD=1 ;;
        --yes|-y) ASSUME_YES=1 ;;
        --dir=*) PANEL_DIR="${arg#*=}" ;;
        -h|--help) usage; exit 0 ;;
        *) die "Option inconnue : $arg (voir --help)" ;;
    esac
done

PANEL_DIR="${PANEL_DIR%/}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SRC="$SCRIPT_DIR/panel"
BLADE="$PANEL_DIR/resources/views/layouts/admin.blade.php"
BACKUP_DIR="$PANEL_DIR/storage/nocturne-backups"

confirm() {
    [ "$ASSUME_YES" -eq 1 ] && return 0
    local answer
    read -r -p "$1 [o/N] " answer || true
    case "$answer" in o|O|oui|Oui|y|Y|yes) return 0 ;; *) return 1 ;; esac
}

printf "\n${c_blue}  Nocturne ${THEME_VERSION}${c_off} — thème pour Pterodactyl Panel\n\n"

# --- Vérifications -----------------------------------------------------------
[ "$(id -u)" -eq 0 ] || die "Lance ce script en root : sudo bash install.sh"
[ -f "$PANEL_DIR/artisan" ] || die "Panel introuvable dans $PANEL_DIR (précise --dir=/chemin/du/panel)."
[ -d "$SRC/resources/scripts" ] || die "Le dossier 'panel/' du thème doit se trouver à côté de install.sh."
[ -f "$BLADE" ] || die "Fichier introuvable : $BLADE"

PANEL_VERSION="$(sed -n "s/.*'version' *=> *'\([^']*\)'.*/\1/p" "$PANEL_DIR/config/app.php" 2>/dev/null | head -n1 || true)"
PANEL_VERSION="${PANEL_VERSION:-inconnue}"
info "Panel détecté : $PANEL_DIR (version $PANEL_VERSION)"
case "$PANEL_VERSION" in
    "$TARGET_PANEL".*) ok "Version compatible." ;;
    *)
        warn "Ce thème est conçu pour Pterodactyl $TARGET_PANEL.x (testé sur 1.15.3)."
        warn "Sur une autre version, des fonctionnalités récentes du panel pourraient être écrasées."
        confirm "Continuer quand même ?" || die "Installation annulée."
        ;;
esac

# --- Sauvegarde --------------------------------------------------------------
STAMP="$(date +%Y%m%d-%H%M%S)"
mkdir -p "$BACKUP_DIR"
BACKUP_PATHS=(resources/scripts resources/views/layouts/admin.blade.php tailwind.config.js public/assets public/themes/pterodactyl/css)
[ -d "$PANEL_DIR/public/nocturne" ] && BACKUP_PATHS+=(public/nocturne)
info "Sauvegarde des fichiers actuels…"
tar -czf "$BACKUP_DIR/backup-$STAMP.tar.gz" -C "$PANEL_DIR" "${BACKUP_PATHS[@]}"
ok "Sauvegarde : $BACKUP_DIR/backup-$STAMP.tar.gz"
if [ ! -d "$PANEL_DIR/resources/scripts/nocturne" ]; then
    # Le panel est actuellement sans thème Nocturne : on garde cet état comme référence d'origine.
    cp -f "$BACKUP_DIR/backup-$STAMP.tar.gz" "$BACKUP_DIR/original.tar.gz"
    ok "État d'origine conservé : $BACKUP_DIR/original.tar.gz"
fi

# --- Copie des fichiers ------------------------------------------------------
info "Remplacement des assets compilés…"
find "$PANEL_DIR/public/assets" -maxdepth 1 -type f \
    \( -name '*.js' -o -name '*.map' -o -name '*.woff' -o -name '*.woff2' -o -name '*.LICENSE.txt' -o -name 'manifest.json' \) -delete
info "Copie des fichiers du thème…"
cp -R "$SRC/." "$PANEL_DIR/"
ok "Fichiers copiés."

# --- Activation du thème admin -----------------------------------------------
ADMIN_LINE="{!! Theme::css('css/nocturne-admin.css?t={cache-version}') !!}"
if grep -q "nocturne-admin.css" "$BLADE"; then
    ok "Thème admin déjà activé."
elif grep -q "css/pterodactyl.css" "$BLADE"; then
    sed -i "/css\/pterodactyl\.css/a\\            ${ADMIN_LINE}" "$BLADE"
    ok "Thème admin activé (admin.blade.php)."
else
    warn "Impossible de trouver la ligne pterodactyl.css dans admin.blade.php."
    warn "Ajoute manuellement dans le <head> : $ADMIN_LINE"
fi

# Pied de page de l'administration : « Copyright © 2026 Sata » au lieu de Pterodactyl Software.
if grep -q 'href="https://pterodactyl.io/">Pterodactyl Software</a>' "$BLADE"; then
    BRAND_URL_SED="${BRAND_URL//&/\\&}"
    BRAND_NAME_SED="${BRAND_NAME//&/\\&}"
    sed -i \
        -e 's|Copyright &copy; 2015 - {{|Copyright \&copy; {{|' \
        -e "s|<a href=\"https://pterodactyl.io/\">Pterodactyl Software</a>|<a href=\"${BRAND_URL_SED}\" target=\"_blank\" rel=\"noopener\">${BRAND_NAME_SED}</a>|" \
        "$BLADE"
    ok "Pied de page de l'admin : ${BRAND_NAME} (${BRAND_URL})."
elif grep -q "${BRAND_URL}" "$BLADE"; then
    ok "Pied de page de l'admin déjà personnalisé."
fi

# --- Compilation (optionnelle) ----------------------------------------------
if [ "$BUILD" -eq 1 ]; then
    info "Compilation des assets (peut prendre quelques minutes)…"
    command -v node >/dev/null 2>&1 || die "Node.js est requis pour --build (version 22 ou plus)."
    NODE_MAJOR="$(node -p 'process.versions.node.split(".")[0]')"
    [ "$NODE_MAJOR" -ge 22 ] || warn "Node.js $NODE_MAJOR détecté : Pterodactyl 1.15 demande Node.js 22 ou plus."
    command -v yarn >/dev/null 2>&1 || die "yarn est requis pour --build : npm i -g yarn"
    (
        cd "$PANEL_DIR"
        yarn install --frozen-lockfile
        yarn build:production
    ) || die "La compilation a échoué. Les assets précompilés du thème restent en place : le panel fonctionne quand même."
    ok "Assets recompilés."
fi

# --- Permissions & caches ----------------------------------------------------
OWNER="$(stat -c '%U:%G' "$PANEL_DIR/public/index.php" 2>/dev/null || echo 'www-data:www-data')"
chown -R "$OWNER" "$PANEL_DIR/resources/scripts" "$PANEL_DIR/public/assets" "$PANEL_DIR/public/nocturne" \
    "$PANEL_DIR/public/themes/pterodactyl/css" "$PANEL_DIR/tailwind.config.js" "$BLADE" 2>/dev/null || true
ok "Propriétaire des fichiers : $OWNER"

if command -v php >/dev/null 2>&1; then
    (cd "$PANEL_DIR" && php artisan view:clear >/dev/null && php artisan config:clear >/dev/null) \
        && ok "Caches Laravel vidés." || warn "Pense à lancer : php artisan view:clear"
else
    warn "PHP introuvable dans le PATH : lance 'php artisan view:clear' dans $PANEL_DIR."
fi

printf "\n${c_green}  Nocturne est installé !${c_off}\n"
printf "  Recharge le panel avec Ctrl+F5 (vide le cache du navigateur).\n"
printf "  Désinstaller : sudo bash uninstall.sh\n\n"
