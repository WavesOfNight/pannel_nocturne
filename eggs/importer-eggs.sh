#!/usr/bin/env bash
# =============================================================================
#  Nocturne — import des eggs de la communauté (github.com/pterodactyl/game-eggs)
# -----------------------------------------------------------------------------
#  Usage :
#     sudo bash eggs/importer-eggs.sh                 # importe tous les eggs, une catégorie par jeu
#     sudo bash eggs/importer-eggs.sh --mise-a-jour   # met aussi à jour les eggs déjà présents
#     sudo bash eggs/importer-eggs.sh --annuler       # retire ce que ce script a importé
#     sudo bash eggs/importer-eggs.sh --dir=/chemin   # panel ailleurs que /var/www/pterodactyl
#     sudo bash eggs/importer-eggs.sh --yes           # aucune question
#     sudo bash eggs/importer-eggs.sh --source=/dossier/game-eggs   # sans téléchargement
# =============================================================================
set -euo pipefail

PANEL_DIR="/var/www/pterodactyl"
ASSUME_YES=0
MODE="importer"
UPDATE_ARG=""
SOURCE_DIR=""
SCRIPT_VERSION="1.0.0"
ARCHIVE_URL="https://github.com/pterodactyl/game-eggs/archive/refs/heads/main.tar.gz"

c_blue='\033[1;34m'; c_green='\033[1;32m'; c_yellow='\033[1;33m'; c_red='\033[1;31m'; c_off='\033[0m'
info() { printf "${c_blue}==>${c_off} %s\n" "$*"; }
ok()   { printf "${c_green} ✓${c_off} %s\n" "$*"; }
warn() { printf "${c_yellow} !${c_off} %s\n" "$*"; }
die()  { printf "${c_red} ✗ %s${c_off}\n" "$*" >&2; exit 1; }

usage() {
    sed -n '3,12p' "$0" | sed 's/^# \{0,1\}//'
}

for arg in "$@"; do
    case "$arg" in
        --mise-a-jour) UPDATE_ARG="--mise-a-jour" ;;
        --annuler) MODE="annuler" ;;
        --yes|-y) ASSUME_YES=1 ;;
        --dir=*) PANEL_DIR="${arg#*=}" ;;
        --source=*) SOURCE_DIR="${arg#*=}" ;;
        -h|--help) usage; exit 0 ;;
        *) die "Option inconnue : $arg (voir --help)" ;;
    esac
done

PANEL_DIR="${PANEL_DIR%/}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PHP_SCRIPT="$SCRIPT_DIR/importer-eggs.php"

confirm() {
    [ "$ASSUME_YES" -eq 1 ] && return 0
    local answer
    read -r -p "$1 [o/N] " answer || true
    case "$answer" in o|O|oui|Oui|y|Y|yes) return 0 ;; *) return 1 ;; esac
}

printf "\n${c_blue}  Nocturne — import des eggs ${SCRIPT_VERSION}${c_off} (github.com/pterodactyl/game-eggs)\n\n"

# --- Vérifications -----------------------------------------------------------
[ "$(id -u)" -eq 0 ] || die "Lance ce script en root : sudo bash eggs/importer-eggs.sh"
[ -f "$PANEL_DIR/artisan" ] || die "Panel introuvable dans $PANEL_DIR (précise --dir=/chemin/du/panel)."
[ -f "$PANEL_DIR/vendor/autoload.php" ] || die "Dépendances du panel absentes ($PANEL_DIR/vendor) : lance « composer install » dans le panel."
[ -f "$PHP_SCRIPT" ] || die "importer-eggs.php doit se trouver à côté de importer-eggs.sh."
command -v php >/dev/null 2>&1 || die "PHP est introuvable dans le PATH."

OWNER="$(stat -c '%U:%G' "$PANEL_DIR/public/index.php" 2>/dev/null || echo 'www-data:www-data')"
TMP_DIR=""

cleanup() {
    if [ -n "$TMP_DIR" ]; then
        rm -rf "$TMP_DIR"
    fi
    # Fichiers que PHP a pu créer en root (journaux Laravel, suivi de l'import) : on les rend au
    # propriétaire du panel, sinon le serveur web ne pourrait plus écrire dans le journal du jour.
    chown -R "$OWNER" "$PANEL_DIR/storage/logs" "$PANEL_DIR/storage/nocturne-backups" 2>/dev/null || true
}
trap cleanup EXIT

run_php() {
    (cd "$PANEL_DIR" && php "$PHP_SCRIPT" "$@")
}

# --- Annulation --------------------------------------------------------------
if [ "$MODE" = "annuler" ]; then
    info "Recherche de ce que ce script a importé…"
    set +e; run_php annuler-plan "$PANEL_DIR" - ; code=$?; set -e
    case "$code" in
        0) ;;
        10) ok "Rien à retirer."; exit 0 ;;
        *) die "L'analyse a échoué (code $code) : rien n'a été modifié." ;;
    esac
    printf "\n"
    warn "Les eggs utilisés par un serveur et les catégories qui contiennent d'autres eggs sont conservés."
    confirm "Retirer ces eggs et ces catégories du panel ?" || die "Annulation abandonnée : rien n'a été retiré."
    info "Suppression…"
    set +e; run_php annuler "$PANEL_DIR" - ; code=$?; set -e
    case "$code" in
        0|10) ok "C'est fait." ;;
        2) warn "Terminé, mais certains éléments n'ont pas pu être retirés (voir ci-dessus)." ;;
        *) die "La suppression s'est arrêtée (code $code). Relance la commande pour terminer." ;;
    esac
    printf "\n"
    exit 0
fi

# --- Récupération des eggs ---------------------------------------------------
if [ -n "$SOURCE_DIR" ]; then
    [ -d "$SOURCE_DIR" ] || die "Dossier introuvable : $SOURCE_DIR"
    EGGS_DIR="$(cd "$SOURCE_DIR" && pwd)"
    ok "Eggs lus depuis $EGGS_DIR"
else
    TMP_DIR="$(mktemp -d)"
    info "Téléchargement des eggs depuis GitHub…"
    if command -v curl >/dev/null 2>&1; then
        curl -fsSL --retry 2 -o "$TMP_DIR/game-eggs.tar.gz" "$ARCHIVE_URL" \
            || die "Téléchargement impossible ($ARCHIVE_URL). Vérifie l'accès à internet du serveur."
    elif command -v wget >/dev/null 2>&1; then
        wget -q -O "$TMP_DIR/game-eggs.tar.gz" "$ARCHIVE_URL" \
            || die "Téléchargement impossible ($ARCHIVE_URL). Vérifie l'accès à internet du serveur."
    else
        die "curl ou wget est nécessaire : apt install curl"
    fi
    mkdir -p "$TMP_DIR/depot"
    tar -xzf "$TMP_DIR/game-eggs.tar.gz" -C "$TMP_DIR/depot" || die "L'archive téléchargée est illisible."
    EGGS_DIR=""
    for dossier in "$TMP_DIR"/depot/*/; do
        EGGS_DIR="${dossier%/}"
        break
    done
    [ -n "$EGGS_DIR" ] && [ -d "$EGGS_DIR" ] || die "L'archive téléchargée est vide."
    ok "Eggs téléchargés."
fi

# --- Analyse puis import -----------------------------------------------------
info "Comparaison avec les catégories et les eggs du panel…"
printf "\n"
set +e; run_php plan "$PANEL_DIR" "$EGGS_DIR" "$UPDATE_ARG"; code=$?; set -e
case "$code" in
    0) ;;
    10)
        printf "\n"
        ok "Tout est déjà importé : rien à faire."
        [ -n "$UPDATE_ARG" ] || printf "   Pour mettre à jour les eggs déjà présents : sudo bash eggs/importer-eggs.sh --mise-a-jour\n"
        printf "\n"
        exit 0
        ;;
    *) die "L'analyse a échoué (code $code) : rien n'a été modifié." ;;
esac

printf "\n"
confirm "Lancer l'import ?" || die "Import annulé : rien n'a été modifié."
info "Import en cours (une à deux minutes)…"
printf "\n"
set +e; run_php importer "$PANEL_DIR" "$EGGS_DIR" "$UPDATE_ARG"; code=$?; set -e
printf "\n"
case "$code" in
    0) ok "Import terminé." ;;
    2) warn "Import terminé, mais certains eggs n'ont pas pu être importés (voir ci-dessus)." ;;
    *) die "L'import s'est arrêté (code $code). Ce qui est déjà importé est conservé : relance la commande pour reprendre." ;;
esac

printf "\n${c_green}  Les eggs sont dans Administration → Nests.${c_off}\n"
printf "  Mettre à jour plus tard : sudo bash eggs/importer-eggs.sh --mise-a-jour\n"
printf "  Tout retirer           : sudo bash eggs/importer-eggs.sh --annuler\n\n"
