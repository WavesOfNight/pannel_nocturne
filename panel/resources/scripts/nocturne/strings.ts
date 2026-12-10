import config from '@/nocturne/config';

/*
 * Libellés ajoutés par le thème Nocturne. Les textes natifs de Pterodactyl
 * (contenu des pages, formulaires…) ne sont pas modifiés.
 */
const fr = {
    // Navigation
    'nav.dashboard': 'Mes serveurs',
    'nav.admin': 'Administration',
    'nav.account': 'Mon compte',
    'nav.logout': 'Déconnexion',
    'nav.search': 'Rechercher un serveur…',
    'nav.menu': 'Menu',
    'nav.close': 'Fermer',
    'nav.home': 'Accueil',
    'nav.viewInAdmin': "Voir dans l'admin",
    'nav.shop': 'Boutique',
    'nav.subscriptions': 'Mes abonnements',
    'auth.noAccount': 'Pas encore de compte ?',
    'auth.register': 'Créer un compte',

    // Sections de la barre latérale
    'section.navigation': 'Navigation',
    'section.account': 'Mon compte',
    'section.shortcuts': 'Accès rapide',
    'section.server': 'Serveur',
    'section.manage': 'Données',
    'section.configuration': 'Configuration',
    'section.other': 'Autres',

    // Pages du compte
    'account./': 'Profil & sécurité',
    'account./api': 'Clés API',
    'account./ssh': 'Clés SSH',
    'account./activity': 'Activité',

    // Pages serveur
    'server./': 'Console',
    'server./files': 'Fichiers',
    'server./databases': 'Bases de données',
    'server./schedules': 'Planification',
    'server./users': 'Utilisateurs',
    'server./backups': 'Sauvegardes',
    'server./network': 'Réseau',
    'server./startup': 'Démarrage',
    'server./settings': 'Paramètres',
    'server./activity': 'Activité',
    'server.files.edit': 'Éditeur',
    'server.schedules.edit': 'Tâche planifiée',

    // Statuts
    'status.running': 'En ligne',
    'status.starting': 'Démarrage',
    'status.stopping': 'Arrêt',
    'status.offline': 'Hors ligne',
    'status.suspended': 'Suspendu',
    'status.installing': 'Installation',
    'status.install_failed': 'Échec installation',
    'status.reinstall_failed': 'Échec réinstallation',
    'status.restoring_backup': 'Restauration',
    'status.transferring': 'Transfert',
    'status.maintenance': 'Maintenance',
    'status.error': 'Erreur de connexion',
    'status.unknown': 'Chargement…',

    // Tableau de bord
    'dashboard.title': 'Mes serveurs',
    'dashboard.subtitle': 'Gère et surveille tous tes serveurs en un coup d’œil.',
    'dashboard.adminTitle': 'Serveurs des autres utilisateurs',
    'dashboard.stat.total': 'Serveurs',
    'dashboard.stat.online': 'En ligne',
    'dashboard.stat.offline': 'Hors ligne',
    'dashboard.stat.other': 'Autres états',
    'dashboard.filter.placeholder': 'Filtrer par nom, IP, UUID…',
    'dashboard.filter.all': 'Tous',
    'dashboard.filter.online': 'En ligne',
    'dashboard.filter.offline': 'Hors ligne',
    'dashboard.toggle.mine': 'Mes serveurs',
    'dashboard.toggle.others': 'Autres serveurs',
    'dashboard.empty.mine': "Aucun serveur n'est associé à ton compte.",
    'dashboard.empty.others': "Aucun autre serveur à afficher.",
    'dashboard.empty.filter': 'Aucun serveur ne correspond à ce filtre.',
    'dashboard.col.address': 'Adresse',
    'dashboard.unlimited': 'Illimité',

    // Ressources
    'resource.cpu': 'CPU',
    'resource.memory': 'RAM',
    'resource.disk': 'Disque',

    // Console
    'console.power.start': 'Démarrer',
    'console.power.restart': 'Redémarrer',
    'console.power.stop': 'Arrêter',
    'console.power.kill': 'Forcer l’arrêt',
    'console.chart.cpu': 'Charge CPU',
    'console.chart.memory': 'Mémoire',
    'console.chart.network': 'Réseau',
    'console.chart.inbound': 'Entrant',
    'console.chart.outbound': 'Sortant',
    'console.stat.address': 'Adresse',
    'console.stat.uptime': 'Uptime',
    'console.stat.cpu': 'Charge CPU',
    'console.stat.memory': 'Mémoire',
    'console.stat.disk': 'Disque',
    'console.stat.rx': 'Réseau entrant',
    'console.stat.tx': 'Réseau sortant',
    'console.command': 'Tape une commande…',

    // Divers
};

type StringKey = keyof typeof fr;

const en: Record<StringKey, string> = {
    'nav.dashboard': 'My servers',
    'nav.admin': 'Admin',
    'nav.account': 'My account',
    'nav.logout': 'Sign out',
    'nav.search': 'Search a server…',
    'nav.menu': 'Menu',
    'nav.close': 'Close',
    'nav.home': 'Home',
    'nav.viewInAdmin': 'View in admin',
    'nav.shop': 'Shop',
    'nav.subscriptions': 'My subscriptions',
    'auth.noAccount': 'No account yet?',
    'auth.register': 'Create an account',

    'section.navigation': 'Navigation',
    'section.account': 'Account',
    'section.shortcuts': 'Quick access',
    'section.server': 'Server',
    'section.manage': 'Data',
    'section.configuration': 'Configuration',
    'section.other': 'Other',

    'account./': 'Profile & security',
    'account./api': 'API Credentials',
    'account./ssh': 'SSH Keys',
    'account./activity': 'Activity',

    'server./': 'Console',
    'server./files': 'Files',
    'server./databases': 'Databases',
    'server./schedules': 'Schedules',
    'server./users': 'Users',
    'server./backups': 'Backups',
    'server./network': 'Network',
    'server./startup': 'Startup',
    'server./settings': 'Settings',
    'server./activity': 'Activity',
    'server.files.edit': 'Editor',
    'server.schedules.edit': 'Schedule',

    'status.running': 'Online',
    'status.starting': 'Starting',
    'status.stopping': 'Stopping',
    'status.offline': 'Offline',
    'status.suspended': 'Suspended',
    'status.installing': 'Installing',
    'status.install_failed': 'Install failed',
    'status.reinstall_failed': 'Reinstall failed',
    'status.restoring_backup': 'Restoring',
    'status.transferring': 'Transferring',
    'status.maintenance': 'Maintenance',
    'status.error': 'Connection error',
    'status.unknown': 'Loading…',

    'dashboard.title': 'My servers',
    'dashboard.subtitle': 'Manage and monitor all of your servers at a glance.',
    'dashboard.adminTitle': "Other users' servers",
    'dashboard.stat.total': 'Servers',
    'dashboard.stat.online': 'Online',
    'dashboard.stat.offline': 'Offline',
    'dashboard.stat.other': 'Other states',
    'dashboard.filter.placeholder': 'Filter by name, IP, UUID…',
    'dashboard.filter.all': 'All',
    'dashboard.filter.online': 'Online',
    'dashboard.filter.offline': 'Offline',
    'dashboard.toggle.mine': 'My servers',
    'dashboard.toggle.others': 'Other servers',
    'dashboard.empty.mine': 'There are no servers associated with your account.',
    'dashboard.empty.others': 'There are no other servers to display.',
    'dashboard.empty.filter': 'No server matches this filter.',
    'dashboard.col.address': 'Address',
    'dashboard.unlimited': 'Unlimited',

    'resource.cpu': 'CPU',
    'resource.memory': 'RAM',
    'resource.disk': 'Disk',

    'console.power.start': 'Start',
    'console.power.restart': 'Restart',
    'console.power.stop': 'Stop',
    'console.power.kill': 'Kill',
    'console.chart.cpu': 'CPU Load',
    'console.chart.memory': 'Memory',
    'console.chart.network': 'Network',
    'console.chart.inbound': 'Inbound',
    'console.chart.outbound': 'Outbound',
    'console.stat.address': 'Address',
    'console.stat.uptime': 'Uptime',
    'console.stat.cpu': 'CPU Load',
    'console.stat.memory': 'Memory',
    'console.stat.disk': 'Disk',
    'console.stat.rx': 'Network (Inbound)',
    'console.stat.tx': 'Network (Outbound)',
    'console.command': 'Type a command…',

};

const dictionaries: Record<string, Record<string, string>> = { fr, en };

/**
 * Retourne le libellé traduit pour la clé donnée. Si la clé n'existe pas
 * (ex. une route ajoutée par un addon), la valeur de repli est utilisée.
 */
export function t(key: StringKey | string, fallback?: string): string {
    const dictionary = dictionaries[config.language] || fr;

    return dictionary[key] ?? fallback ?? (fr as Record<string, string>)[key] ?? key;
}
