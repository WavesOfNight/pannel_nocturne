#!/usr/bin/env bash
# =============================================================================
#  Nocturne — désinstallation de la traduction française (retour à l'anglais)
# -----------------------------------------------------------------------------
#  Usage :
#     sudo bash uninstall.sh                # restaure les fichiers d'avant la traduction
#     sudo bash uninstall.sh --dir=/chemin  # panel ailleurs que /var/www/pterodactyl
#     sudo bash uninstall.sh --yes          # aucune question
#  À lancer AVANT de désinstaller le thème Nocturne lui-même.
# =============================================================================
set -euo pipefail

PANEL_DIR="/var/www/pterodactyl"
ASSUME_YES=0

c_blue='\033[1;34m'; c_green='\033[1;32m'; c_yellow='\033[1;33m'; c_red='\033[1;31m'; c_off='\033[0m'
info() { printf "${c_blue}==>${c_off} %s\n" "$*"; }
ok()   { printf "${c_green} ✓${c_off} %s\n" "$*"; }
warn() { printf "${c_yellow} !${c_off} %s\n" "$*"; }
die()  { printf "${c_red} ✗ %s${c_off}\n" "$*" >&2; exit 1; }

for arg in "$@"; do
    case "$arg" in
        --dir=*) PANEL_DIR="${arg#*=}" ;;
        --yes|-y) ASSUME_YES=1 ;;
        -h|--help) sed -n '3,9p' "$0" | sed 's/^# \{0,1\}//'; exit 0 ;;
        *) die "Option inconnue : $arg (voir --help)" ;;
    esac
done

PANEL_DIR="${PANEL_DIR%/}"
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
CONTROLE="$SCRIPT_DIR/controle.txt"
BACKUP_DIR="$PANEL_DIR/storage/nocturne-backups"
BACKUP="$BACKUP_DIR/fr-original.tar.gz"
NEW_FILES="$BACKUP_DIR/fr-nouveaux-fichiers.txt"
STATE="$BACKUP_DIR/fr-etat.txt"

HAS_PHP=0
command -v php >/dev/null 2>&1 && HAS_PHP=1
artisan() { (cd "$PANEL_DIR" && php artisan "$@"); }

[ "$(id -u)" -eq 0 ] || die "Lance ce script en root : sudo bash uninstall.sh"
[ -f "$PANEL_DIR/artisan" ] || die "Panel introuvable dans $PANEL_DIR (précise --dir=/chemin/du/panel)."
[ -f "$BACKUP" ] || die "Sauvegarde d'origine introuvable : $BACKUP (la traduction a-t-elle été installée avec install.sh ?)"
tar -tzf "$BACKUP" >/dev/null 2>&1 || die "Sauvegarde illisible ou corrompue : $BACKUP"
[ -f "$CONTROLE" ] || die "controle.txt doit se trouver à côté de uninstall.sh."

info "Restauration depuis : $BACKUP"
if [ "$ASSUME_YES" -ne 1 ]; then
    read -r -p "Remettre le panel en anglais ? [o/N] " answer || true
    case "$answer" in o|O|oui|Oui|y|Y|yes) ;; *) die "Annulé." ;; esac
fi

# Sauvegarde de sécurité de l'état actuel (traduit), au cas où.
STAMP="$(date +%Y%m%d-%H%M%S)"
LIST="$(mktemp)"
trap 'rm -f "$LIST"' EXIT
while read -r _ _ path; do
    [ -n "${path:-}" ] && [ -e "$PANEL_DIR/$path" ] && echo "$path" >> "$LIST"
done < "$CONTROLE"
echo "public/assets" >> "$LIST"
tar -czf "$BACKUP_DIR/fr-before-uninstall-$STAMP.tar.gz" -C "$PANEL_DIR" -T "$LIST"
ok "État actuel sauvegardé : storage/nocturne-backups/fr-before-uninstall-$STAMP.tar.gz"

# Fichiers ajoutés par la traduction (fichiers de langue fr, permissions en français).
if [ -f "$NEW_FILES" ]; then
    while IFS= read -r path; do
        [ -n "$path" ] && rm -f "$PANEL_DIR/$path"
    done < "$NEW_FILES"
    # Dossiers devenus vides (sinon le panel proposerait encore « Français » dans la liste des langues).
    [ -d "$PANEL_DIR/resources/lang/fr" ] && find "$PANEL_DIR/resources/lang/fr" -depth -type d -empty -delete 2>/dev/null || true
fi

find "$PANEL_DIR/public/assets" -maxdepth 1 -type f \
    \( -name '*.js' -o -name '*.map' -o -name '*.woff' -o -name '*.woff2' -o -name '*.LICENSE.txt' -o -name 'manifest.json' \) -delete
tar -xzf "$BACKUP" -C "$PANEL_DIR"
ok "Fichiers d'origine (anglais) restaurés."

# Langue par défaut et comptes : retour aux valeurs d'avant la traduction.
if [ -f "$STATE" ]; then
    PREV_APP_LOCALE=""; PREV_DB_LOCALE=""; USERS_FR=0
    # shellcheck disable=SC1090
    . "$STATE"
    ENV_FILE="$PANEL_DIR/.env"
    if grep -q '^PREV_APP_LOCALE=' "$STATE" && [ -f "$ENV_FILE" ]; then
        sed -i "s/^APP_LOCALE=.*/APP_LOCALE=${PREV_APP_LOCALE:-en}/" "$ENV_FILE"
        ok "APP_LOCALE remis à « ${PREV_APP_LOCALE:-en} » dans .env."
    fi
    if [ "$HAS_PHP" -eq 1 ]; then
        if grep -q '^PREV_DB_LOCALE=' "$STATE"; then
            if [ -n "$PREV_DB_LOCALE" ]; then
                artisan tinker --execute="app(\Pterodactyl\Contracts\Repository\SettingsRepositoryInterface::class)->set('settings::app:locale', '${PREV_DB_LOCALE}');" >/dev/null 2>&1 || true
            else
                artisan tinker --execute="app(\Pterodactyl\Contracts\Repository\SettingsRepositoryInterface::class)->forget('settings::app:locale');" >/dev/null 2>&1 || true
            fi
            ok "Réglage « Langue par défaut » restauré."
        fi
        if [ "${USERS_FR:-0}" = "1" ]; then
            artisan tinker --execute="\Pterodactyl\Models\User::query()->where('language', 'fr')->update(['language' => 'en']);" >/dev/null 2>&1 \
                && ok "Comptes repassés en anglais." || warn "Repasse les comptes en anglais depuis Admin → Utilisateurs."
        fi
    else
        warn "PHP introuvable : remets la langue par défaut sur English dans Admin → Paramètres."
    fi
fi

# La traduction est retirée : les références d'installation repartent de zéro.
mv -f "$BACKUP" "$BACKUP_DIR/fr-original-restauree-$STAMP.tar.gz"
rm -f "$NEW_FILES" "$STATE"

OWNER="$(stat -c '%U:%G' "$PANEL_DIR/public/index.php" 2>/dev/null || echo 'www-data:www-data')"
while read -r _ _ path; do
    [ -n "${path:-}" ] && [ -e "$PANEL_DIR/$path" ] && chown "$OWNER" "$PANEL_DIR/$path" 2>/dev/null || true
done < "$CONTROLE"
chown -R "$OWNER" "$PANEL_DIR/public/assets" "$PANEL_DIR/storage/logs" "$PANEL_DIR/storage/framework" \
    "$PANEL_DIR/bootstrap/cache" 2>/dev/null || true

if [ "$HAS_PHP" -eq 1 ]; then
    artisan view:clear >/dev/null && artisan config:clear >/dev/null && ok "Caches Laravel vidés." \
        || warn "Pense à lancer : php artisan view:clear && php artisan config:clear"
    artisan queue:restart >/dev/null 2>&1 || true
fi

printf "\n${c_green}  Traduction française désinstallée.${c_off} Recharge le panel avec Ctrl+F5.\n\n"
