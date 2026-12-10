// Traduction française des permissions des sous-utilisateurs.
// Le panel envoie ces textes en anglais depuis son API (app/Models/Permission.php) :
// on les remplace côté interface, à partir de leur clé. Une permission inconnue
// (ajoutée par une extension, par exemple) garde simplement son texte d'origine.

interface PermissionGroupFr {
    title: string;
    description: string;
    keys: Record<string, string>;
}

const groups: Record<string, PermissionGroupFr> = {
    websocket: {
        title: 'WebSocket',
        description:
            'Permet de se connecter au WebSocket du serveur pour voir la console et les statistiques en temps réel.',
        keys: {
            connect: 'Permet de se connecter au WebSocket du serveur pour suivre la console.',
        },
    },
    control: {
        title: 'Contrôle',
        description: 'Gère la possibilité de démarrer, arrêter ou redémarrer le serveur et d’envoyer des commandes.',
        keys: {
            console: 'Permet d’envoyer des commandes au serveur depuis la console.',
            start: 'Permet de démarrer le serveur s’il est arrêté.',
            stop: 'Permet d’arrêter le serveur s’il est en marche.',
            restart:
                'Permet de redémarrer le serveur. Il peut ainsi le démarrer s’il est hors ligne, mais pas l’arrêter complètement.',
        },
    },
    user: {
        title: 'Utilisateurs',
        description:
            'Permet de gérer les autres sous-utilisateurs du serveur. Il ne pourra jamais modifier son propre compte ni attribuer des permissions qu’il n’a pas lui-même.',
        keys: {
            create: 'Permet d’ajouter de nouveaux sous-utilisateurs au serveur.',
            read: 'Permet de voir les sous-utilisateurs du serveur et leurs permissions.',
            update: 'Permet de modifier les autres sous-utilisateurs.',
            delete: 'Permet de retirer un sous-utilisateur du serveur.',
        },
    },
    file: {
        title: 'Fichiers',
        description: 'Gère l’accès aux fichiers du serveur.',
        keys: {
            create: 'Permet de créer des fichiers et des dossiers depuis le panel ou par envoi direct.',
            read: 'Permet de voir le contenu des dossiers, mais pas d’ouvrir ni de télécharger les fichiers.',
            'read-content': 'Permet d’ouvrir le contenu d’un fichier. Autorise aussi le téléchargement des fichiers.',
            update: 'Permet de modifier le contenu d’un fichier ou d’un dossier existant.',
            delete: 'Permet de supprimer des fichiers ou des dossiers.',
            archive: 'Permet de compresser le contenu d’un dossier et de décompresser les archives existantes.',
            sftp: 'Permet de se connecter en SFTP et de gérer les fichiers selon les autres permissions de fichiers attribuées.',
        },
    },
    backup: {
        title: 'Sauvegardes',
        description: 'Gère la création et la gestion des sauvegardes du serveur.',
        keys: {
            create: 'Permet de créer de nouvelles sauvegardes du serveur.',
            read: 'Permet de voir toutes les sauvegardes du serveur.',
            delete: 'Permet de supprimer des sauvegardes.',
            download:
                'Permet de télécharger une sauvegarde du serveur. Attention : cela donne accès à tous les fichiers du serveur contenus dans la sauvegarde.',
            restore:
                'Permet de restaurer une sauvegarde du serveur. Attention : cela permet de supprimer tous les fichiers du serveur au passage.',
        },
    },
    allocation: {
        title: 'Réseau',
        description: 'Gère les adresses et ports attribués au serveur.',
        keys: {
            read: 'Permet de voir toutes les adresses attribuées au serveur. L’adresse principale reste toujours visible pour tout utilisateur ayant accès au serveur.',
            create: 'Permet d’attribuer des adresses supplémentaires au serveur.',
            update: 'Permet de changer l’adresse principale du serveur et d’ajouter des remarques à chaque adresse.',
            delete: 'Permet de retirer une adresse du serveur.',
        },
    },
    startup: {
        title: 'Démarrage',
        description: 'Gère l’accès aux paramètres de démarrage du serveur.',
        keys: {
            read: 'Permet de voir les variables de démarrage du serveur.',
            update: 'Permet de modifier les variables de démarrage du serveur.',
            'docker-image': 'Permet de changer l’image Docker utilisée pour exécuter le serveur.',
        },
    },
    database: {
        title: 'Bases de données',
        description: 'Gère l’accès aux bases de données du serveur.',
        keys: {
            create: 'Permet de créer une nouvelle base de données pour le serveur.',
            read: 'Permet de voir les bases de données associées au serveur.',
            update: 'Permet de changer le mot de passe d’une base de données. Sans la permission view_password, le nouveau mot de passe ne sera pas affiché.',
            delete: 'Permet de supprimer une base de données du serveur.',
            view_password: 'Permet de voir le mot de passe des bases de données du serveur.',
        },
    },
    schedule: {
        title: 'Tâches planifiées',
        description: 'Gère l’accès aux tâches planifiées du serveur.',
        keys: {
            create: 'Permet de créer de nouvelles tâches planifiées pour le serveur.',
            read: 'Permet de voir les tâches planifiées du serveur et leurs actions.',
            update: 'Permet de modifier les tâches planifiées du serveur et leurs actions.',
            delete: 'Permet de supprimer des tâches planifiées du serveur.',
        },
    },
    settings: {
        title: 'Paramètres',
        description: 'Gère l’accès aux paramètres du serveur.',
        keys: {
            rename: 'Permet de renommer le serveur et de modifier sa description.',
            reinstall: 'Permet de lancer la réinstallation du serveur.',
        },
    },
    activity: {
        title: 'Activité',
        description: 'Gère l’accès au journal d’activité du serveur.',
        keys: {
            read: 'Permet de consulter le journal d’activité du serveur.',
        },
    },
};

// Libellés courts affichés à la place des clés techniques (create, read…).
const keyLabels: Record<string, string> = {
    connect: 'connexion',
    console: 'console',
    start: 'démarrer',
    stop: 'arrêter',
    restart: 'redémarrer',
    create: 'créer',
    read: 'voir',
    'read-content': 'lire le contenu',
    update: 'modifier',
    delete: 'supprimer',
    archive: 'archiver',
    sftp: 'sftp',
    download: 'télécharger',
    restore: 'restaurer',
    'docker-image': 'image docker',
    view_password: 'voir le mot de passe',
    rename: 'renommer',
    reinstall: 'réinstaller',
};

export const permissionGroupTitle = (group: string): string => groups[group]?.title ?? group;

export const permissionGroupDescription = (group: string, fallback: string): string =>
    groups[group]?.description ?? fallback;

export const permissionDescription = (group: string, key: string, fallback: string): string =>
    groups[group]?.keys[key] ?? fallback;

export const permissionKeyLabel = (key: string): string => keyLabels[key] ?? key;
