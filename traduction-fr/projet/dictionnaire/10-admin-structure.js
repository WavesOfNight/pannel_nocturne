// Administration : gabarit général (menu, en-tête), onglets des paramètres, e-mails, accueil admin.
const { ligne } = require('./_outils');
const V = 'resources/views/';

module.exports = {
    [V + 'layouts/admin.blade.php']: [
        ['<span class="sr-only">Toggle navigation</span>', '<span class="sr-only">Afficher ou masquer la navigation</span>'],
        ['alt="User Image"', 'alt="Avatar"'],
        ['title="Exit Admin Control"', 'title="Quitter l’administration"'],
        ['title="Logout"', 'title="Déconnexion"'],
        ['<li class="header">BASIC ADMINISTRATION</li>', '<li class="header">ADMINISTRATION</li>'],
        ['<span>Overview</span>', '<span>Vue d’ensemble</span>'],
        ['<span>Settings</span>', '<span>Paramètres</span>'],
        ['<span>Application API</span>', '<span>API de l’application</span>'],
        ['<li class="header">MANAGEMENT</li>', '<li class="header">GESTION</li>'],
        ['<span>Databases</span>', '<span>Bases de données</span>'],
        ['<span>Locations</span>', '<span>Emplacements</span>'],
        ['<span>Nodes</span>', '<span>Nœuds</span>'],
        ['<span>Servers</span>', '<span>Serveurs</span>'],
        ['<span>Users</span>', '<span>Utilisateurs</span>'],
        ['<li class="header">SERVICE MANAGEMENT</li>', '<li class="header">SERVICES</li>'],
        ['<span>Mounts</span>', '<span>Montages</span>'],
        ['There was an error validating the data provided.<br><br>', 'Les données envoyées contiennent des erreurs.<br><br>'],
        ["title: 'Do you want to log out?'", "title: 'Veux-tu te déconnecter ?'"],
        ["confirmButtonText: 'Log out'", "confirmButtonText: 'Se déconnecter'"],
        // Boutons par défaut des fenêtres de confirmation (SweetAlert) en français.
        ligne(
            "{!! Theme::js('js/admin/functions.js?t={cache-version}') !!}",
            "{!! Theme::js('js/admin/functions.js?t={cache-version}') !!}\n<script>swal.setDefaults({ cancelButtonText: 'Annuler', confirmButtonText: 'Confirmer' });</script>"
        ),
    ],
    [V + 'partials/admin/settings/notice.blade.php']: [
        [
            'Your Panel is currently configured to read settings from the environment only. You will need to set <code>APP_ENVIRONMENT_ONLY=false</code> in your environment file in order to load settings dynamically.',
            'Ton panel est configuré pour lire ses paramètres uniquement depuis l’environnement. Indique <code>APP_ENVIRONMENT_ONLY=false</code> dans ton fichier d’environnement (.env) pour pouvoir les modifier ici.',
        ],
    ],
    [V + 'partials/admin/settings/nav.blade.php']: [
        ['}}">General</a></li>', '}}">Général</a></li>'],
        ['}}">Mail</a></li>', '}}">E-mails</a></li>'],
        ['}}">Advanced</a></li>', '}}">Avancé</a></li>'],
    ],
    [V + 'vendor/notifications/email.blade.php']: [
        ligne('Whoops!', 'Oups !'),
        ligne('Hello!', 'Bonjour !'),
        ['Regards,<br>{{ config(\'app.name\') }}', 'Cordialement,<br>{{ config(\'app.name\') }}'],
        ligne(
            'If you’re having trouble clicking the "{{ $actionText }}" button,\ncopy and paste the URL below into your web browser:',
            'Si le bouton « {{ $actionText }} » ne fonctionne pas, copie et colle\nl’adresse ci-dessous dans ton navigateur :'
        ),
        ligne('All rights reserved.', 'Tous droits réservés.'),
    ],
    [V + 'vendor/notifications/email-plain.blade.php']: [
        ["echo $level == 'error' ? 'Whoops!' : 'Hello!', \"\\n\\n\";", "echo $level == 'error' ? 'Oups !' : 'Bonjour !', \"\\n\\n\";"],
        ["echo 'Regards,', \"\\n\";", "echo 'Cordialement,', \"\\n\";"],
    ],
    [V + 'admin/index.blade.php']: [
        ligne('Administration', 'Administration générale'),
        [
            '<h1>Administrative Overview<small>A quick glance at your system.</small></h1>',
            '<h1>Vue d’ensemble<small>Un coup d’œil rapide sur ton système.</small></h1>',
        ],
        ['<li class="active">Index</li>', '<li class="active">Accueil</li>'],
        ['<h3 class="box-title">System Information</h3>', '<h3 class="box-title">Informations système</h3>'],
        [
            'You are running Pterodactyl Panel version <code>{{ config(\'app.version\') }}</code>. Your panel is up-to-date!',
            'Tu utilises Pterodactyl Panel en version <code>{{ config(\'app.version\') }}</code>. Ton panel est à jour !',
        ],
        ['Your panel is <strong>not up-to-date!</strong> The latest version is <a', 'Ton panel <strong>n’est pas à jour !</strong> La dernière version est <a'],
        [
            '</code></a> and you are currently running version <code>{{ config(\'app.version\') }}</code>. You can find instructions on how to update your panel <a href="https://pterodactyl.io/panel/1.0/updating.html">here</a>.',
            '</code></a> et tu utilises actuellement la version <code>{{ config(\'app.version\') }}</code>. Les instructions de mise à jour sont disponibles <a href="https://pterodactyl.io/panel/1.0/updating.html">ici</a>.',
        ],
        ['</i> Get Help <small>(via Discord)</small></button>', '</i> Obtenir de l’aide <small>(sur Discord)</small></button>'],
        ['</i> Support the Project</button>', '</i> Soutenir le projet</button>'],
    ],
};
