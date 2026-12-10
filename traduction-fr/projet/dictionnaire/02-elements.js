// Composants partagés : confirmations, erreurs, pagination, journal d'activité, formats.
const S = 'resources/scripts/';
const E = S + 'components/elements/';

module.exports = {
    [E + 'ConfirmationModal.tsx']: [['\n                    Cancel\n', '\n                    Annuler\n']],
    [E + 'CopyOnClick.tsx']: [
        ['`Copied "${String(text)}" to clipboard.`', '`« ${String(text)} » copié dans le presse-papiers.`'],
        ["'Copied text to clipboard.'", "'Texte copié dans le presse-papiers.'"],
    ],
    [E + 'ErrorBoundary.tsx']: [
        [
            'An error was encountered by the application while rendering this view. Try refreshing the page.',
            'Une erreur est survenue lors de l’affichage de cette page. Essaie de recharger la page.',
        ],
    ],
    [E + 'PermissionRoute.tsx']: [
        ["title={'Access Denied'}", "title={'Accès refusé'}"],
        ["'You do not have permission to access this page.'", "'Tu n’as pas la permission d’accéder à cette page.'"],
    ],
    [S + 'hoc/RequireServerPermission.tsx']: [
        ["title={'Access Denied'}", "title={'Accès refusé'}"],
        ["'You do not have permission to access this page.'", "'Tu n’as pas la permission d’accéder à cette page.'"],
    ],
    [E + 'ScreenBlock.tsx']: [
        ["title || 'Something went wrong'", "title || 'Une erreur est survenue'"],
        ["message || 'The requested resource was not found.'", "message || 'La ressource demandée est introuvable.'"],
    ],
    [E + 'activity/ActivityLogEntry.tsx']: [
        ["import { format, formatDistanceToNowStrict } from 'date-fns';", "import { format, formatDistanceToNowStrict } from 'date-fns';\nimport { fr } from 'date-fns/locale';"],
        ["actor?.email || 'System User'", "actor?.email || 'Utilisateur système'"],
        ["actor?.username || 'System'", "actor?.username || 'Système'"],
        ["content={'Using API Key'}", "content={'Via une clé API'}"],
        ["content={'Using SFTP'}", "content={'Via SFTP'}"],
        ["format(activity.timestamp, 'MMM do, yyyy H:mm:ss')", "format(activity.timestamp, \"d MMM yyyy 'à' HH:mm:ss\", { locale: fr })"],
        ['formatDistanceToNowStrict(activity.timestamp, { addSuffix: true })', 'formatDistanceToNowStrict(activity.timestamp, { addSuffix: true, locale: fr })'],
    ],
    [E + 'activity/ActivityLogMetaButton.tsx']: [
        ["title={'Metadata'}", "title={'Métadonnées'}"],
        ['>Close</Button.Text>', '>Fermer</Button.Text>'],
        ["aria-describedby={'View additional event metadata'}", "aria-describedby={'Voir les métadonnées de l’événement'}"],
    ],
    [E + 'dialog/ConfirmationDialog.tsx']: [
        ["confirm = 'Okay'", "confirm = 'Confirmer'"],
        ['>Cancel</Button.Text>', '>Annuler</Button.Text>'],
    ],
    [E + 'table/PaginationFooter.tsx']: [
        ['                Showing&nbsp;\n', '                Affichage de&nbsp;\n'],
        ['                &nbsp;to&nbsp;\n', '                &nbsp;à&nbsp;\n'],
        ["{end}</span> of&nbsp;", "{end}</span> sur&nbsp;"],
        ['{pagination.total}</span> results.', '{pagination.total}</span> résultat(s).'],
    ],
    [S + 'state/flashes.ts']: [["title: 'Error'", "title: 'Erreur'"]],
    [S + 'lib/formatters.ts']: [
        ["['Bytes', 'KiB', 'MiB', 'GiB', 'TiB']", "['octets', 'Kio', 'Mio', 'Gio', 'Tio']"],
        ["return '0 Bytes';", "return '0 octet';"],
        // Virgule décimale française : 45,98 Mio.
        ['return `${value} ${', "return `${value.toLocaleString('fr-FR')} ${"],
    ],
    // Pourcentage CPU de la liste des serveurs (thème Nocturne) : 37,0 %.
    [S + 'components/dashboard/ServerRow.tsx']: [
        ['`${stats.cpuUsagePercent.toFixed(1)} %`', "`${stats.cpuUsagePercent.toFixed(1).replace('.', ',')} %`"],
    ],
    [S + 'api/http.ts']: [
        [
            '    return error.message;\n}',
            [
                '    // Messages génériques d’axios traduits en français.',
                "    const message: string = error.message || '';",
                "    if (message === 'Network Error') return 'Erreur réseau : impossible de joindre le serveur.';",
                "    if (/^timeout of \\d+ms exceeded$/.test(message)) return 'Le serveur met trop de temps à répondre.';",
                '    const status = /^Request failed with status code (\\d+)$/.exec(message);',
                "    if (status) return `La requête a échoué (code ${status[1]}).`;",
                '',
                '    return message;',
                '}',
            ].join('\n'),
        ],
    ],
    [S + 'api/server/files/compressFiles.ts']: [
        [
            "'It looks like this archive is taking a long time to generate. It will appear once completed.'",
            "'La création de cette archive prend du temps. Elle apparaîtra une fois terminée.'",
        ],
    ],
    [S + 'api/server/files/decompressFiles.ts']: [
        [
            "'It looks like this archive is taking a long time to be unarchived. Once completed the unarchived files will appear.'",
            "'La décompression de cette archive prend du temps. Les fichiers apparaîtront une fois terminée.'",
        ],
    ],
};
