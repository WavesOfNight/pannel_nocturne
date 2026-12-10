// Serveur : états bloquants, console, statistiques, journal d'activité, sauvegardes.
const S = 'resources/scripts/components/server/';

module.exports = {
    [S + 'ConflictStateRenderer.tsx']: [
        ["title={'Running Installer'}", "title={'Installation en cours'}"],
        ["'Your server should be ready soon, please try again in a few minutes.'", "'Ton serveur sera bientôt prêt, réessaie dans quelques minutes.'"],
        ["title={'Server Suspended'}", "title={'Serveur suspendu'}"],
        ["'This server is suspended and cannot be accessed.'", "'Ce serveur est suspendu et n’est pas accessible.'"],
        ["title={'Node under Maintenance'}", "title={'Nœud en maintenance'}"],
        ["'The node of this server is currently under maintenance.'", "'Le nœud de ce serveur est actuellement en maintenance.'"],
        ["isTransferring ? 'Transferring' : 'Restoring from Backup'", "isTransferring ? 'Transfert en cours' : 'Restauration d’une sauvegarde'"],
        ["'Your server is being transferred to a new node, please check back later.'", "'Ton serveur est en cours de transfert vers un nouveau nœud, reviens un peu plus tard.'"],
        [
            "'Your server is currently being restored from a backup, please check back in a few minutes.'",
            "'Ton serveur est en cours de restauration depuis une sauvegarde, reviens dans quelques minutes.'",
        ],
    ],
    [S + 'UptimeDuration.tsx']: [
        ['{days}d {hours}h {minutes}m', '{days}j {hours}h {minutes}min'],
        ['{hours}h {minutes}m {seconds}s', '{hours}h {minutes}min {seconds}s'],
    ],
    [S + 'ServerActivityLogContainer.tsx']: [
        ["title={'Activity Log'}", "title={'Activité'}"],
        ['Clear Filters <XCircleIcon', 'Effacer les filtres <XCircleIcon'],
        ['>No activity logs available for this server.</p>', '>Aucune activité enregistrée pour ce serveur.</p>'],
    ],
    [S + 'console/Console.tsx']: [
        ["TERMINAL_PRELUDE + 'Transfer has failed.\\u001b[0m'", "TERMINAL_PRELUDE + 'Le transfert a échoué.\\u001b[0m'"],
        [
            "    const handlePowerChangeEvent = (state: string) =>\n        terminal.writeln(TERMINAL_PRELUDE + 'Server marked as ' + state + '...\\u001b[0m');",
            [
                '    const powerStates: Record<string, string> = {',
                "        running: 'en ligne',",
                "        offline: 'hors ligne',",
                "        starting: 'en démarrage',",
                "        stopping: 'en arrêt',",
                '    };',
                '',
                '    const handlePowerChangeEvent = (state: string) =>',
                "        terminal.writeln(TERMINAL_PRELUDE + 'Serveur marqué comme ' + (powerStates[state] || state) + '…\\u001b[0m');",
            ].join('\n'),
        ],
        ["aria-label={'Console command input.'}", "aria-label={'Saisie de commande pour la console.'}"],
    ],
    [S + 'console/PowerButtons.tsx']: [
        ["title={'Forcibly Stop Process'}", "title={'Forcer l’arrêt du processus'}"],
        ["confirm={'Continue'}", "confirm={'Continuer'}"],
        ['Forcibly stopping a server can lead to data corruption.', 'Forcer l’arrêt d’un serveur peut corrompre ses données.'],
    ],
    [S + 'console/ServerConsoleContainer.tsx']: [
        [
            "'The node of this server is currently under maintenance and all actions are unavailable.'",
            "'Le nœud de ce serveur est en maintenance : aucune action n’est disponible.'",
        ],
        [
            "'This server is currently running its installation process and most actions are unavailable.'",
            "'Ce serveur est en cours d’installation : la plupart des actions sont indisponibles.'",
        ],
        [
            "'This server is currently being transferred to another node and all actions are unavailable.'",
            "'Ce serveur est en cours de transfert vers un autre nœud : aucune action n’est disponible.'",
        ],
    ],
    [S + 'console/ServerDetailsBlock.tsx']: [
        ["                    'Offline'\n", "                    'Hors ligne'\n"],
        ['>Offline</span>', '>Hors ligne</span>'],
        ['{stats.cpu.toFixed(2)}%</Limit>', "{stats.cpu.toFixed(2).replace('.', ',')} %</Limit>"],
    ],
    [S + 'console/StatGraphs.tsx']: [
        ["useChartTickLabel('Memory',", "useChartTickLabel('Mémoire',"],
        ["limits.memory, 'MiB',", "limits.memory, 'Mio',"],
        ["useChart('Network',", "useChart('Réseau',"],
        ["!index ? 'Network Out' : 'Network In'", "!index ? 'Sortant' : 'Entrant'"],
    ],
    [S + 'backups/BackupContainer.tsx']: [
        ["title={'Backups'}", "title={'Sauvegardes'}"],
        ['"Looks like we\'ve run out of backups to show you, try going back a page."', "'Il n’y a plus de sauvegardes à afficher, reviens à la page précédente.'"],
        ["'It looks like there are no backups currently stored for this server.'", "'Aucune sauvegarde n’est enregistrée pour ce serveur.'"],
        [
            'Backups cannot be created for this server because the backup limit is set to 0.',
            'Impossible de créer des sauvegardes pour ce serveur : la limite de sauvegardes est fixée à 0.',
        ],
    ],
    [S + 'backups/BackupContextMenu.tsx']: [
        ['title={`Unlock "${backup.name}"`}', 'title={`Déverrouiller « ${backup.name} »`}'],
        [
            'This backup will no longer be protected from automated or accidental deletions.',
            'Cette sauvegarde ne sera plus protégée contre les suppressions automatiques ou accidentelles.',
        ],
        ["confirm={'Restore'}", "confirm={'Restaurer'}"],
        ['title={`Restore "${backup.name}"`}', 'title={`Restaurer « ${backup.name} »`}'],
        [
            '                    Your server will be stopped. You will not be able to control the power state, access the file\n                    manager, or create additional backups until completed.\n',
            '                    Ton serveur va être arrêté. Jusqu’à la fin de la restauration, tu ne pourras ni le démarrer ou\n                    l’arrêter, ni accéder au gestionnaire de fichiers, ni créer d’autres sauvegardes.\n',
        ],
        ['                        Delete all files before restoring backup.\n', '                        Supprimer tous les fichiers avant de restaurer la sauvegarde.\n'],
        ['title={`Delete "${backup.name}"`}', 'title={`Supprimer « ${backup.name} »`}'],
        ["confirm={'Continue'}", "confirm={'Continuer'}"],
        [
            'This is a permanent operation. The backup cannot be recovered once deleted.',
            'Cette opération est définitive : une sauvegarde supprimée ne peut pas être récupérée.',
        ],
        ['<span css={tw`ml-2`}>Download</span>', '<span css={tw`ml-2`}>Télécharger</span>'],
        ['<span css={tw`ml-2`}>Restore</span>', '<span css={tw`ml-2`}>Restaurer</span>'],
        ["backup.isLocked ? 'Unlock' : 'Lock'", "backup.isLocked ? 'Déverrouiller' : 'Verrouiller'"],
        ['<span css={tw`ml-2`}>Delete</span>', '<span css={tw`ml-2`}>Supprimer</span>'],
    ],
    [S + 'backups/BackupRow.tsx']: [
        ["import { format, formatDistanceToNow } from 'date-fns';", "import { format, formatDistanceToNow } from 'date-fns';\nimport { fr } from 'date-fns/locale';"],
        ['\n                                Failed\n', '\n                                Échec\n'],
        ["format(backup.createdAt, 'ddd, MMMM do, yyyy HH:mm:ss')", "format(backup.createdAt, \"EEEE d MMMM yyyy 'à' HH:mm:ss\", { locale: fr })"],
        [
            'formatDistanceToNow(backup.createdAt, { includeSeconds: true, addSuffix: true })',
            'formatDistanceToNow(backup.createdAt, { includeSeconds: true, addSuffix: true, locale: fr })',
        ],
        ['uppercase mt-1`}>Created</p>', 'uppercase mt-1`}>Créée</p>'],
    ],
    [S + 'backups/CreateBackupButton.tsx']: [
        ['>Create server backup</h2>', '>Créer une sauvegarde du serveur</h2>'],
        ["label={'Backup name'}", "label={'Nom de la sauvegarde'}"],
        ["'If provided, the name that should be used to reference this backup.'", "'Facultatif : le nom qui servira à identifier cette sauvegarde.'"],
        ["label={'Ignored Files & Directories'}", "label={'Fichiers et dossiers ignorés'}"],
        [
            '                            Enter the files or folders to ignore while generating this backup. Leave blank to use\n                            the contents of the .pteroignore file in the root of the server directory if present.\n                            Wildcard matching of files and folders is supported in addition to negating a rule by\n                            prefixing the path with an exclamation point.\n',
            '                            Indique les fichiers ou dossiers à ignorer pendant la sauvegarde. Laisse vide pour\n                            utiliser le fichier .pteroignore à la racine du serveur, s’il existe. Les jokers (*) sont\n                            acceptés, et une règle peut être inversée en préfixant le chemin par un point\n                            d’exclamation.\n',
        ],
        ["label={'Locked'}", "label={'Verrouillée'}"],
        ["'Prevents this backup from being deleted until explicitly unlocked.'", "'Empêche la suppression de cette sauvegarde tant qu’elle n’est pas déverrouillée.'"],
        ['\n                        Start backup\n', '\n                        Lancer la sauvegarde\n'],
        ['\n                Create backup\n', '\n                Créer une sauvegarde\n'],
    ],
};
