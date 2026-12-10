// Administration : nests et eggs (configuration, variables, script d'installation).
// « Nest » et « Egg » sont gardés tels quels : ce sont les noms des concepts dans Pterodactyl et sa documentation.
const { ligne } = require('./_outils');
const A = 'resources/views/admin/';

// Onglets et fil d'Ariane communs aux pages d'un egg.
const EGG_NAV = [['$egg->id) }}">Install Script</a></li>', '$egg->id) }}">Script d’installation</a></li>']];

const FORCE_IP = [
    ['class="strong">Force Outgoing IP</label>', 'class="strong">Forcer l’IP sortante</label>'],
    ligne(
        "Forces all outgoing network traffic to have its Source IP NATed to the IP of the server's primary allocation IP.\nRequired for certain games to work properly when the Node has multiple public IP addresses.",
        'Force tout le trafic réseau sortant à utiliser (via NAT) l’adresse IP principale du serveur comme IP source.\nNécessaire au bon fonctionnement de certains jeux quand le nœud dispose de plusieurs adresses IP publiques.'
    ),
    ligne(
        'Enabling this option will disable internal networking for any servers using this egg,\ncausing them to be unable to internally access other servers on the same node.',
        'Activer cette option désactive le réseau interne pour tous les serveurs utilisant cet egg :\nils ne pourront plus joindre en interne les autres serveurs du même nœud.'
    ),
];

const PROCESS = [
    ['>Process Management</h3>', '>Gestion du processus</h3>'],
    ['class="form-label">Copy Settings From</label>', 'class="form-label">Copier les réglages de</label>'],
    ['<option value="">None</option>', '<option value="">Aucun</option>'],
    ['class="form-label">Stop Command</label>', 'class="form-label">Commande d’arrêt</label>'],
    [
        '>The command that should be sent to server processes to stop them gracefully. If you need to send a <code>SIGINT</code> you should enter <code>^C</code> here.</p>',
        '>Commande envoyée au processus du serveur pour l’arrêter proprement. Pour envoyer un <code>SIGINT</code>, saisis <code>^C</code>.</p>',
    ],
    ['class="form-label">Log Configuration</label>', 'class="form-label">Configuration des journaux</label>'],
    [
        '>This should be a JSON representation of where log files are stored, and whether or not the daemon should be creating custom logs.</p>',
        '>Représentation JSON de l’emplacement des fichiers journaux, et de la création ou non de journaux personnalisés par le daemon.</p>',
    ],
    ['class="form-label">Configuration Files</label>', 'class="form-label">Fichiers de configuration</label>'],
    [
        '>This should be a JSON representation of configuration files to modify and what parts should be changed.</p>',
        '>Représentation JSON des fichiers de configuration à modifier et des parties à changer.</p>',
    ],
    ['class="form-label">Start Configuration</label>', 'class="form-label">Configuration du démarrage</label>'],
    [
        '>This should be a JSON representation of what values the daemon should be looking for when booting a server to determine completion.</p>',
        '>Représentation JSON des valeurs que le daemon doit repérer au démarrage d’un serveur pour savoir qu’il est prêt.</p>',
    ],
    ['class="control-label">Features</label>', 'class="control-label">Fonctionnalités</label>'],
    [
        '>Additional features belonging to the egg. Useful for configuring additional panel modifications.</p>',
        '>Fonctionnalités supplémentaires de l’egg. Utile pour configurer des modifications additionnelles du panel.</p>',
    ],
];

const VARIABLE_FORM = [
    ['class="form-label">Name</label>', 'class="form-label">Nom</label>'],
    ['class="form-label">Environment Variable</label>', 'class="form-label">Variable d’environnement</label>'],
    ['class="form-label">Default Value</label>', 'class="form-label">Valeur par défaut</label>'],
    ['>Users Can View</option>', '>Visible par les utilisateurs</option>'],
    ['>Users Can Edit</option>', '>Modifiable par les utilisateurs</option>'],
    ['class="form-label">Input Rules</label>', 'class="form-label">Règles de saisie</label>'],
    [
        'These rules are defined using standard <a href="https://laravel.com/docs/11.x/validation#available-validation-rules" target="_blank">Laravel Framework validation rules</a>.',
        'Ces règles utilisent les <a href="https://laravel.com/docs/11.x/validation#available-validation-rules" target="_blank">règles de validation standard de Laravel</a>.',
    ],
];

module.exports = {
    [A + 'nests/index.blade.php']: [
        ['<h1>Nests<small>All nests currently available on this system.</small></h1>', '<h1>Nests<small>Tous les nests disponibles sur ce système.</small></h1>'],
        [
            'Eggs are a powerful feature of Pterodactyl Panel that allow for extreme flexibility and configuration. Please note that while powerful, modifying an egg wrongly can very easily brick your servers and cause more problems. Please avoid editing our default eggs — those provided by <code>support@pterodactyl.io</code> — unless you are absolutely sure of what you are doing.',
            'Les eggs sont une fonctionnalité puissante de Pterodactyl qui offre une grande souplesse de configuration. Attention : un egg mal modifié peut très facilement rendre tes serveurs inutilisables. Évite de modifier les eggs par défaut — ceux fournis par <code>support@pterodactyl.io</code> — sauf si tu sais exactement ce que tu fais.',
        ],
        ['>Configured Nests</h3>', '>Nests configurés</h3>'],
        ['</i> Import Egg</a>', '</i> Importer un egg</a>'],
        ['class="btn btn-primary btn-sm">Create New</a>', 'class="btn btn-primary btn-sm">Créer</a>'],
        ['<th>Name</th>', '<th>Nom</th>'],
        ['<th class="text-center">Servers</th>', '<th class="text-center">Serveurs</th>'],
        ['aria-label="Close"', 'aria-label="Fermer"'],
        ['>Import an Egg</h4>', '>Importer un egg</h4>'],
        ['>Egg File <span class="field-required"></span></label>', '>Fichier de l’egg <span class="field-required"></span></label>'],
        [
            '>Select the <code>.json</code> file for the new egg that you wish to import.</p>',
            '>Choisis le fichier <code>.json</code> de l’egg à importer.</p>',
        ],
        ['>Associated Nest <span class="field-required"></span></label>', '>Nest associé <span class="field-required"></span></label>'],
        [
            '>Select the nest that this egg will be associated with from the dropdown. If you wish to associate it with a new nest you will need to create that nest before continuing.</p>',
            '>Choisis dans la liste le nest auquel associer cet egg. Pour l’associer à un nouveau nest, crée d’abord ce nest.</p>',
        ],
        ['data-dismiss="modal">Cancel</button>', 'data-dismiss="modal">Annuler</button>'],
        ['class="btn btn-primary">Import</button>', 'class="btn btn-primary">Importer</button>'],
    ],
    [A + 'nests/new.blade.php']: [
        ligne('New Nest', 'Nouveau nest'),
        ['<h1>New Nest<small>Configure a new nest to deploy to all nodes.</small></h1>', '<h1>Nouveau nest<small>Configure un nouveau nest à déployer sur tous les nœuds.</small></h1>'],
        ['<li class="active">New</li>', '<li class="active">Nouveau</li>'],
        ['<h3 class="box-title">New Nest</h3>', '<h3 class="box-title">Nouveau nest</h3>'],
        ['<label class="control-label">Name</label>', '<label class="control-label">Nom</label>'],
        [
            '<small>This should be a descriptive category name that encompasses all of the eggs within the nest.</small>',
            '<small>Un nom de catégorie explicite qui regroupe tous les eggs de ce nest.</small>',
        ],
        ['pull-right">Save</button>', 'pull-right">Enregistrer</button>'],
    ],
    [A + 'nests/view.blade.php']: [
        ['<label class="control-label">Name <span class="field-required"></span></label>', '<label class="control-label">Nom <span class="field-required"></span></label>'],
        [
            '<small>This should be a descriptive category name that encompasses all of the options within the service.</small>',
            '<small>Un nom de catégorie explicite qui regroupe tous les eggs de ce nest.</small>',
        ],
        ['pull-right">Save</button>', 'pull-right">Enregistrer</button>'],
        ['<label class="control-label">Nest ID</label>', '<label class="control-label">ID du nest</label>'],
        [
            '>A unique ID used for identification of this nest internally and through the API.</p>',
            '>Identifiant unique de ce nest, utilisé en interne et par l’API.</p>',
        ],
        ['<label class="control-label">Author</label>', '<label class="control-label">Auteur</label>'],
        [
            '>The author of this service option. Please direct questions and issues to them unless this is an official option authored by <code>support@pterodactyl.io</code>.</p>',
            '>Auteur de ce nest. Adresse-lui tes questions et problèmes, sauf s’il s’agit d’un nest officiel signé <code>support@pterodactyl.io</code>.</p>',
        ],
        [
            '>A UUID that all servers using this option are assigned for identification purposes.</p>',
            '>UUID attribué à tous les serveurs qui utilisent ce nest, pour les identifier.</p>',
        ],
        ['>Nest Eggs</h3>', '>Eggs du nest</h3>'],
        ['<th>Name</th>', '<th>Nom</th>'],
        ['<th class="text-center">Servers</th>', '<th class="text-center">Serveurs</th>'],
        ['>New Egg</button>', '>Nouvel egg</button>'],
        ["$(this).find('i').html(' Delete Nest');", "$(this).find('i').html(' Supprimer le nest');"],
    ],
    [A + 'eggs/new.blade.php']: [
        ligne('Nests &rarr; New Egg', 'Nests &rarr; Nouvel egg'),
        ['<h1>New Egg<small>Create a new Egg to assign to servers.</small></h1>', '<h1>Nouvel egg<small>Crée un nouvel egg à attribuer aux serveurs.</small></h1>'],
        ['<li class="active">New Egg</li>', '<li class="active">Nouvel egg</li>'],
        ['class="form-label">Associated Nest</label>', 'class="form-label">Nest associé</label>'],
        [
            '>Think of a Nest as a category. You can put multiple Eggs in a nest, but consider putting only Eggs that are related to each other in each Nest.</p>',
            '>Un nest est une catégorie : il peut contenir plusieurs eggs, idéalement liés entre eux.</p>',
        ],
        ['class="form-label">Name</label>', 'class="form-label">Nom</label>'],
        [
            '>A simple, human-readable name to use as an identifier for this Egg. This is what users will see as their game server type.</p>',
            '>Nom simple et lisible pour identifier cet egg. C’est le type de serveur de jeu que verront les utilisateurs.</p>',
        ],
        ['>A description of this Egg.</p>', '>Description de cet egg.</p>'],
        ...FORCE_IP,
        ['class="control-label">Docker Images</label>', 'class="control-label">Images Docker</label>'],
        [
            '>The docker images available to servers using this egg. Enter one per line. Users will be able to select from this list of images if more than one value is provided.</p>',
            '>Images Docker disponibles pour les serveurs utilisant cet egg, une par ligne. Si plusieurs sont indiquées, les utilisateurs pourront choisir dans cette liste.</p>',
        ],
        ['class="control-label">Startup Command</label>', 'class="control-label">Commande de démarrage</label>'],
        [
            '>The default startup command that should be used for new servers created with this Egg. You can change this per-server as needed.</p>',
            '>Commande de démarrage par défaut des nouveaux serveurs créés avec cet egg. Elle reste modifiable serveur par serveur.</p>',
        ],
        ...PROCESS,
        [
            "<p>All fields are required unless you select a separate option from the 'Copy Settings From' dropdown, in which case fields may be left blank to use the values from that option.</p>",
            '<p>Tous les champs sont obligatoires, sauf si tu choisis un egg dans la liste « Copier les réglages de » : les champs laissés vides reprendront alors ses valeurs.</p>',
        ],
        [
            '>If you would like to default to settings from another Egg select it from the dropdown above.</p>',
            '>Pour reprendre par défaut les réglages d’un autre egg, choisis-le dans la liste ci-dessus.</p>',
        ],
        ['class="btn btn-success btn-sm pull-right">Create</button>', 'class="btn btn-success btn-sm pull-right">Créer</button>'],
    ],
    [A + 'eggs/view.blade.php']: [
        ...EGG_NAV,
        ['class="control-label">Egg File</label>', 'class="control-label">Fichier de l’egg</label>'],
        [
            '>If you would like to replace settings for this Egg by uploading a new JSON file, simply select it here and press "Update Egg". This will not change any existing startup strings or Docker images for existing servers.</p>',
            '>Pour remplacer les réglages de cet egg par un nouveau fichier JSON, choisis-le ici puis clique sur « Mettre à jour l’egg ». Les commandes de démarrage et images Docker des serveurs existants ne seront pas modifiées.</p>',
        ],
        ['pull-right">Update Egg</button>', 'pull-right">Mettre à jour l’egg</button>'],
        ['class="control-label">Name <span class="field-required"></span></label>', 'class="control-label">Nom <span class="field-required"></span></label>'],
        ['>A simple, human-readable name to use as an identifier for this Egg.</p>', '>Nom simple et lisible pour identifier cet egg.</p>'],
        [
            '>This is the globally unique identifier for this Egg which the Daemon uses as an identifier.</p>',
            '>Identifiant unique global de cet egg, utilisé par le daemon.</p>',
        ],
        ['class="control-label">Author</label>', 'class="control-label">Auteur</label>'],
        [
            '>The author of this version of the Egg. Uploading a new Egg configuration from a different author will change this.</p>',
            '>Auteur de cette version de l’egg. Il change si tu importes une configuration d’un autre auteur.</p>',
        ],
        ['class="control-label">Docker Images <span class="field-required"></span></label>', 'class="control-label">Images Docker <span class="field-required"></span></label>'],
        ligne(
            'The docker images available to servers using this egg. Enter one per line. Users\nwill be able to select from this list of images if more than one value is provided.\nOptionally, a display name may be provided by prefixing the image with the name\nfollowed by a pipe character, and then the image URL. Example: <code>Display Name|ghcr.io/my/egg</code>',
            'Images Docker disponibles pour les serveurs utilisant cet egg, une par ligne. Si plusieurs\nsont indiquées, les utilisateurs pourront choisir dans cette liste. Tu peux aussi donner un\nnom d’affichage en le plaçant avant l’image, suivi d’une barre verticale puis de l’adresse\nde l’image. Exemple : <code>Nom affiché|ghcr.io/my/egg</code>'
        ),
        ...FORCE_IP,
        [
            '>A description of this Egg that will be displayed throughout the Panel as needed.</p>',
            '>Description de cet egg, affichée dans le panel lorsque c’est utile.</p>',
        ],
        ['class="control-label">Startup Command <span class="field-required"></span></label>', 'class="control-label">Commande de démarrage <span class="field-required"></span></label>'],
        [
            '>The default startup command that should be used for new servers using this Egg.</p>',
            '>Commande de démarrage par défaut des nouveaux serveurs utilisant cet egg.</p>',
        ],
        ...PROCESS,
        [
            '<p>The following configuration options should not be edited unless you understand how this system works. If wrongly modified it is possible for the daemon to break.</p>',
            '<p>Ne modifie les options suivantes que si tu comprends leur fonctionnement : une mauvaise valeur peut empêcher le daemon de fonctionner.</p>',
        ],
        [
            "<p>All fields are required unless you select a separate option from the 'Copy Settings From' dropdown, in which case fields may be left blank to use the values from that Egg.</p>",
            '<p>Tous les champs sont obligatoires, sauf si tu choisis un egg dans la liste « Copier les réglages de » : les champs laissés vides reprendront alors ses valeurs.</p>',
        ],
        [
            '>If you would like to default to settings from another Egg select it from the menu above.</p>',
            '>Pour reprendre par défaut les réglages d’un autre egg, choisis-le dans la liste ci-dessus.</p>',
        ],
        ['pull-right">Save</button>', 'pull-right">Enregistrer</button>'],
        ['style="margin-right:10px;">Export</a>', 'style="margin-right:10px;">Exporter</a>'],
        ["$(this).find('i').html(' Delete Egg');", "$(this).find('i').html(' Supprimer l’egg');"],
    ],
    [A + 'eggs/variables.blade.php']: [
        ['<small>Managing variables for this Egg.</small>', '<small>Gestion des variables de cet egg.</small>'],
        ...EGG_NAV,
        ['data-target="#newVariableModal">Create New Variable</a>', 'data-target="#newVariableModal">Nouvelle variable</a>'],
        ...VARIABLE_FORM,
        [
            '>This variable can be accessed in the startup command by using <code>{{ $variable->env_variable }}</code>.</p>',
            '>Cette variable est utilisable dans la commande de démarrage avec <code>{{ $variable->env_variable }}</code>.</p>',
        ],
        ['pull-right" name="_method" value="PATCH" type="submit">Save</button>', 'pull-right" name="_method" value="PATCH" type="submit">Enregistrer</button>'],
        ['aria-label="Close"', 'aria-label="Fermer"'],
        ['>Create New Egg Variable</h4>', '>Nouvelle variable d’egg</h4>'],
        ['<label class="control-label">Name <span class="field-required"></span></label>', '<label class="control-label">Nom <span class="field-required"></span></label>'],
        ['>Environment Variable <span class="field-required"></span></label>', '>Variable d’environnement <span class="field-required"></span></label>'],
        ['<label class="control-label">Default Value</label>', '<label class="control-label">Valeur par défaut</label>'],
        [
            '>This variable can be accessed in the startup command by entering <code>@{{environment variable value}}</code>.</p>',
            '>Cette variable est utilisable dans la commande de démarrage en saisissant <code>@{{valeur de la variable d’environnement}}</code>.</p>',
        ],
        ['>Input Rules <span class="field-required"></span></label>', '>Règles de saisie <span class="field-required"></span></label>'],
        ['data-dismiss="modal">Close</button>', 'data-dismiss="modal">Fermer</button>'],
        ['class="btn btn-primary">Create Variable</button>', 'class="btn btn-primary">Créer la variable</button>'],
        ["$(this).find('i').html(' Delete Variable');", "$(this).find('i').html(' Supprimer la variable');"],
    ],
    [A + 'eggs/scripts.blade.php']: [
        ligne('Nests &rarr; Egg: {{ $egg->name }} &rarr; Install Script', 'Nests &rarr; Egg : {{ $egg->name }} &rarr; Script d’installation'),
        ['<small>Manage the install script for this Egg.</small>', '<small>Gère le script d’installation de cet egg.</small>'],
        ...EGG_NAV,
        ['<h3 class="box-title">Install Script</h3>', '<h3 class="box-title">Script d’installation</h3>'],
        [
            'This service option is copying installation scripts and container options from <a',
            'Cet egg reprend le script d’installation et les options de conteneur de <a',
        ],
        [
            '</a>. Any changes you make to this script will not apply unless you select "None" from the dropdown box below.',
            '</a>. Tes modifications de ce script ne s’appliqueront que si tu choisis « Aucun » dans la liste ci-dessous.',
        ],
        ['<label class="control-label">Copy Script From</label>', '<label class="control-label">Copier le script de</label>'],
        ['<option value="">None</option>', '<option value="">Aucun</option>'],
        [
            '>If selected, script above will be ignored and script from selected option will be used in place.</p>',
            '>Si un egg est choisi, le script ci-dessus est ignoré au profit du script de cet egg.</p>',
        ],
        ['<label class="control-label">Script Container</label>', '<label class="control-label">Conteneur du script</label>'],
        ['>Docker container to use when running this script for the server.</p>', '>Conteneur Docker utilisé pour exécuter ce script sur le serveur.</p>'],
        ['<label class="control-label">Script Entrypoint Command</label>', '<label class="control-label">Commande d’entrée du script</label>'],
        ['>The entrypoint command to use for this script.</p>', '>Commande d’entrée (entrypoint) utilisée pour ce script.</p>'],
        ligne('The following service options rely on this script:', 'Les eggs suivants utilisent ce script :'),
        ['<em>none</em>', '<em>aucun</em>'],
        ['pull-right">Save</button>', 'pull-right">Enregistrer</button>'],
    ],
};
