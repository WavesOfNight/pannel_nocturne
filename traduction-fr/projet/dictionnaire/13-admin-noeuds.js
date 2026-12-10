// Administration : nœuds (liste, création, aperçu, paramètres, configuration, adresses, serveurs).
const { ligne } = require('./_outils');
const N = 'resources/views/admin/nodes/';

const TABS = [
    ['}}">About</a></li>', '}}">À propos</a></li>'],
    ['$node->id) }}">Settings</a></li>', '$node->id) }}">Paramètres</a></li>'],
    ['$node->id) }}">Allocation</a></li>', '$node->id) }}">Adresses</a></li>'],
    ['$node->id) }}">Servers</a></li>', '$node->id) }}">Serveurs</a></li>'],
    ['}}">Nodes</a></li>', '}}">Nœuds</a></li>'],
];

// Champs communs à la création et aux paramètres d'un nœud.
const NODE_FORM = [
    [
        'Character limits: <code>a-zA-Z0-9_.-</code> and <code>[Space]</code> (min 1, max 100 characters).',
        'Caractères autorisés : <code>a-zA-Z0-9_.-</code> et <code>[Espace]</code> (de 1 à 100 caractères).',
    ],
    ['Communicate Over SSL</label>', 'Communication via SSL</label>'],
    ['<label for="pSSLTrue"> Use SSL Connection</label>', '<label for="pSSLTrue"> Connexion SSL (HTTPS)</label>'],
    ['<label for="pSSLFalse"> Use HTTP Connection</label>', '<label for="pSSLFalse"> Connexion HTTP</label>'],
    [
        'In most cases you should select to use a SSL connection. If using an IP Address or you do not wish to use SSL at all, select a HTTP connection.',
        'Dans la plupart des cas, choisis une connexion SSL. Si tu utilises une adresse IP ou ne veux pas du tout de SSL, choisis une connexion HTTP.',
    ],
    ['<label for="pProxyFalse"> Not Behind Proxy </label>', '<label for="pProxyFalse"> Pas de proxy </label>'],
    ['<label for="pProxyTrue"> Behind Proxy </label>', '<label for="pProxyTrue"> Derrière un proxy </label>'],
    [
        'If you are running the daemon behind a proxy such as Cloudflare, select this to have the daemon skip looking for certificates on boot.',
        'Si le daemon fonctionne derrière un proxy comme Cloudflare, coche cette option pour qu’il ne cherche pas de certificats au démarrage.',
    ],
    ['">Total Memory</label>', '">Mémoire totale</label>'],
    ['Daemon Port</label>', 'Port du daemon</label>'],
    ['Daemon SFTP Port</label>', 'Port SFTP du daemon</label>'],
    [
        "The daemon runs its own SFTP management container and does not use the SSHd process on the main physical server. <Strong>Do not use the same port that you have assigned for your physical server's SSH process.</strong>",
        'Le daemon fait tourner son propre conteneur SFTP et n’utilise pas le processus SSHd de la machine physique. <strong>N’utilise pas le même port que celui du SSH de ta machine physique.</strong>',
    ],
];

const OVERALLOC = (what) =>
    `Enter the total amount of ${what} available for new servers. If you would like to allow overallocation of ${what} enter the percentage that you want to allow. To disable checking for overallocation enter <code>-1</code> into the field. Entering <code>0</code> will prevent creating new servers if it would put the node over the limit.`;
const SURALLOC = (quoi) =>
    `Quantité totale de ${quoi} disponible pour les nouveaux serveurs. Pour autoriser une surallocation, indique le pourcentage voulu. Pour désactiver la vérification, saisis <code>-1</code>. Avec <code>0</code>, aucun serveur ne pourra être créé s’il fait dépasser la limite du nœud.`;

module.exports = {
    [N + 'index.blade.php']: [
        ligne('List Nodes', 'Liste des nœuds'),
        ['<h1>Nodes<small>All nodes available on the system.</small></h1>', '<h1>Nœuds<small>Tous les nœuds disponibles sur le système.</small></h1>'],
        ['<li class="active">Nodes</li>', '<li class="active">Nœuds</li>'],
        ['>Node List</h3>', '>Liste des nœuds</h3>'],
        ['margin-left:-1px;">Create New</button>', 'margin-left:-1px;">Créer</button>'],
        ['<th>Name</th>', '<th>Nom</th>'],
        ['<th>Location</th>', '<th>Emplacement</th>'],
        ['<th>Memory</th>', '<th>Mémoire</th>'],
        ['<th>Disk</th>', '<th>Disque</th>'],
        ['<th class="text-center">Servers</th>', '<th class="text-center">Serveurs</th>'],
        [
            "'Error connecting to node! Check browser console for details.'",
            "'Impossible de joindre le nœud ! Consulte la console du navigateur pour plus de détails.'",
        ],
    ],
    [N + 'new.blade.php']: [
        ligne('Nodes &rarr; New', 'Nœuds &rarr; Nouveau'),
        [
            '<h1>New Node<small>Create a new local or remote node for servers to be installed to.</small></h1>',
            '<h1>Nouveau nœud<small>Crée un nœud local ou distant sur lequel installer des serveurs.</small></h1>',
        ],
        ['}}">Nodes</a></li>', '}}">Nœuds</a></li>'],
        ['<li class="active">New</li>', '<li class="active">Nouveau</li>'],
        ['>Basic Details</h3>', '>Informations de base</h3>'],
        ['class="form-label">Name</label>', 'class="form-label">Nom</label>'],
        ['class="form-label">Location</label>', 'class="form-label">Emplacement</label>'],
        ['>Node Visibility</label>', '>Visibilité du nœud</label>'],
        ['<label for="pPublicFalse"> Private </label>', '<label for="pPublicFalse"> Privé </label>'],
        [
            'By setting a node to <code>private</code> you will be denying the ability to auto-deploy to this node.',
            'En rendant un nœud <code>privé</code>, tu empêches le déploiement automatique sur ce nœud.',
        ],
        [
            'Please enter domain name (e.g <code>node.example.com</code>) to be used for connecting to the daemon. An IP address may be used <em>only</em> if you are not using SSL for this node.',
            'Saisis le nom de domaine (par ex. <code>node.example.com</code>) utilisé pour se connecter au daemon. Une adresse IP ne peut être utilisée <em>que</em> si ce nœud n’utilise pas SSL.',
        ],
        [
            'Your Panel is currently configured to use a secure connection. In order for browsers to connect to your node it <strong>must</strong> use a SSL connection.',
            'Ton panel utilise une connexion sécurisée : pour que les navigateurs puissent joindre ton nœud, celui-ci <strong>doit</strong> utiliser SSL.',
        ],
        ['class="form-label">Behind Proxy</label>', 'class="form-label">Derrière un proxy</label>'],
        ...NODE_FORM,
        ['>Daemon Server File Directory</label>', '>Dossier des fichiers serveurs du daemon</label>'],
        [
            'Enter the directory where server files should be stored. <strong>If you use OVH you should check your partition scheme. You may need to use <code>/home/daemon-data</code> to have enough space.</strong>',
            'Dossier dans lequel les fichiers des serveurs seront stockés. <strong>Si tu es chez OVH, vérifie ton partitionnement : il faudra peut-être utiliser <code>/home/daemon-data</code> pour avoir assez d’espace.</strong>',
        ],
        ['>Memory Over-Allocation</label>', '>Surallocation de mémoire</label>'],
        [OVERALLOC('memory'), SURALLOC('mémoire')],
        ['>Total Disk Space</label>', '>Espace disque total</label>'],
        ['>Disk Over-Allocation</label>', '>Surallocation de disque</label>'],
        [OVERALLOC('disk space'), SURALLOC('espace disque')],
        [
            ' If you will be running the daemon behind CloudFlare&reg; you should set the daemon port to <code>8443</code> to allow websocket proxying over SSL.',
            ' Si le daemon fonctionne derrière CloudFlare&reg;, règle son port sur <code>8443</code> pour permettre le passage du WebSocket via SSL.',
        ],
        ['>Create Node</button>', '>Créer le nœud</button>'],
    ],
    [N + 'view/index.blade.php']: [
        ['<small>A quick overview of your node.</small>', '<small>Aperçu rapide de ton nœud.</small>'],
        ...TABS,
        ['<h3 class="box-title">Information</h3>', '<h3 class="box-title">Informations</h3>'],
        ['<td>Daemon Version</td>', '<td>Version du daemon</td>'],
        ['(Latest: <code>', '(dernière : <code>'],
        ['<td>System Information</td>', '<td>Système</td>'],
        ['<td>Total CPU Threads</td>', '<td>Threads CPU</td>'],
        ['>Delete Node</h3>', '>Supprimer le nœud</h3>'],
        [
            '>Deleting a node is a irreversible action and will immediately remove this node from the panel. There must be no servers associated with this node in order to continue.</p>',
            '>La suppression d’un nœud est irréversible et le retire immédiatement du panel. Aucun serveur ne doit être associé à ce nœud pour continuer.</p>',
        ],
        ['>Yes, Delete This Node</button>', '>Oui, supprimer ce nœud</button>'],
        ['>At-a-Glance</h3>', '>En un coup d’œil</h3>'],
        ['<span class="info-box-text">This node is under</span>', '<span class="info-box-text">Ce nœud est en</span>'],
        ['<span class="info-box-text">Disk Space Allocated</span>', '<span class="info-box-text">Espace disque alloué</span>'],
        ['<span class="info-box-text">Memory Allocated</span>', '<span class="info-box-text">Mémoire allouée</span>'],
        ['<span class="info-box-text">Total Servers</span>', '<span class="info-box-text">Serveurs</span>'],
    ],
    [N + 'view/configuration.blade.php']: [
        ['<small>Your daemon configuration file.</small>', '<small>Le fichier de configuration de ton daemon.</small>'],
        ...TABS,
        ['>Configuration File</h3>', '>Fichier de configuration</h3>'],
        [
            "This file should be placed in your daemon's root directory (usually <code>/etc/pterodactyl</code>) in a file called <code>config.yml</code>.",
            'Ce fichier doit être placé dans le dossier racine du daemon (généralement <code>/etc/pterodactyl</code>), sous le nom <code>config.yml</code>.',
        ],
        ['>Auto-Deploy</h3>', '>Déploiement automatique</h3>'],
        ligne(
            'Use the button below to generate a custom deployment command that can be used to configure\nwings on the target server with a single command.',
            'Utilise le bouton ci-dessous pour générer une commande de déploiement qui configure\nWings sur le serveur cible en une seule commande.'
        ),
        ['>Generate Token</button>', '>Générer un jeton</button>'],
        ["title: 'Token created.'", "title: 'Jeton créé.'"],
        ["text: '<p>To auto-configure your node run the following command:<br />", "text: '<p>Pour configurer automatiquement ton nœud, lance la commande suivante :<br />"],
        ["title: 'Error'", "title: 'Erreur'"],
        ["text: 'Something went wrong creating your token.'", "text: 'Une erreur est survenue lors de la création du jeton.'"],
    ],
    [N + 'view/servers.blade.php']: [
        ['<small>All servers currently assigned to this node.</small>', '<small>Tous les serveurs attribués à ce nœud.</small>'],
        ...TABS,
        ['<li class="active">Servers</li>', '<li class="active">Serveurs</li>'],
        ['>Server List</h3>', '>Liste des serveurs</h3>'],
        ['<th>Server Name</th>', '<th>Nom du serveur</th>'],
        ['<th>Owner</th>', '<th>Propriétaire</th>'],
    ],
    [N + 'view/settings.blade.php']: [
        ['<small>Configure your node settings.</small>', '<small>Configure les paramètres de ton nœud.</small>'],
        ...TABS,
        ['<li class="active">Settings</li>', '<li class="active">Paramètres</li>'],
        ['<h3 class="box-title">Settings</h3>', '<h3 class="box-title">Paramètres</h3>'],
        ['>Node Name</label>', '>Nom du nœud</label>'],
        ['class="control-label">Location</label>', 'class="control-label">Emplacement</label>'],
        [
            '>Allow Automatic Allocation <sup><a data-toggle="tooltip" data-placement="top" title="Allow automatic allocation to this Node?">?</a></sup></label>',
            '>Attribution automatique <sup><a data-toggle="tooltip" data-placement="top" title="Autoriser l’attribution automatique sur ce nœud ?">?</a></sup></label>',
        ],
        ['style="padding-left:5px;">Yes</label>', 'style="padding-left:5px;">Oui</label>'],
        ['style="padding-left:5px;">No</label>', 'style="padding-left:5px;">Non</label>'],
        ['>Fully Qualified Domain Name</label>', '>Nom de domaine complet (FQDN)</label>'],
        [
            'Please enter domain name (e.g <code>node.example.com</code>) to be used for connecting to the daemon. An IP address may only be used if you are not using SSL for this node.',
            'Saisis le nom de domaine (par ex. <code>node.example.com</code>) utilisé pour se connecter au daemon. Une adresse IP ne peut être utilisée que si ce nœud n’utilise pas SSL.',
        ],
        [
            'title="Why do I need a FQDN?" data-content="In order to secure communications between your server and this node we use SSL. We cannot generate a SSL certificate for IP Addresses, and as such you will need to provide a FQDN.">Why?</a>',
            'title="Pourquoi un FQDN ?" data-content="Les échanges entre ton serveur et ce nœud sont sécurisés par SSL. Un certificat SSL ne peut pas être généré pour une adresse IP : il faut donc un nom de domaine (FQDN).">Pourquoi ?</a>',
        ],
        ['</span> Behind Proxy</label>', '</span> Derrière un proxy</label>'],
        ['</span> Maintenance Mode</label>', '</span> Mode maintenance</label>'],
        ['<label for="pMaintenanceFalse"> Disabled</label>', '<label for="pMaintenanceFalse"> Désactivé</label>'],
        ['<label for="pMaintenanceTrue"> Enabled</label>', '<label for="pMaintenanceTrue"> Activé</label>'],
        [
            "If the node is marked as 'Under Maintenance' users won't be able to access servers that are on this node.",
            'Si le nœud est en maintenance, les utilisateurs ne pourront pas accéder aux serveurs qu’il héberge.',
        ],
        ...NODE_FORM,
        ['>Allocation Limits</h3>', '>Limites d’allocation</h3>'],
        ['class="control-label">Overallocate</label>', 'class="control-label">Surallocation</label>'],
        [
            'Enter the total amount of memory available on this node for allocation to servers. You may also provide a percentage that can allow allocation of more than the defined memory.',
            'Quantité totale de mémoire de ce nœud attribuable aux serveurs. Tu peux aussi indiquer un pourcentage pour autoriser une allocation au-delà de cette valeur.',
        ],
        ['class="control-label">Disk Space</label>', 'class="control-label">Espace disque</label>'],
        [
            'Enter the total amount of disk space available on this node for server allocation. You may also provide a percentage that will determine the amount of disk space over the set limit to allow.',
            'Espace disque total de ce nœud attribuable aux serveurs. Tu peux aussi indiquer un pourcentage de dépassement autorisé au-delà de cette limite.',
        ],
        ['>General Configuration</h3>', '>Configuration générale</h3>'],
        ['>Maximum Web Upload Filesize</label>', '>Taille max. des envois web</label>'],
        [
            '<small>Enter the maximum size of files that can be uploaded through the web-based file manager.</small>',
            '<small>Taille maximale des fichiers pouvant être envoyés via le gestionnaire de fichiers web.</small>',
        ],
        ['>Save Settings</h3>', '>Enregistrer les paramètres</h3>'],
        ['>Reset Daemon Master Key</label>', '>Réinitialiser la clé maître du daemon</label>'],
        [
            '<small>Resetting the daemon master key will void any request coming from the old key. This key is used for all sensitive operations on the daemon including server creation and deletion. We suggest changing this key regularly for security.</small>',
            '<small>Réinitialiser la clé maître invalide toute requête utilisant l’ancienne clé. Cette clé sert à toutes les opérations sensibles du daemon, dont la création et la suppression de serveurs. Pour plus de sécurité, change-la régulièrement.</small>',
        ],
        ['>Save Changes</button>', '>Enregistrer</button>'],
    ],
    [N + 'view/allocation.blade.php']: [
        ['<small>Control allocations available for servers on this node.</small>', '<small>Gère les adresses disponibles pour les serveurs de ce nœud.</small>'],
        ...TABS,
        ['<li class="active">Allocations</li>', '<li class="active">Adresses</li>'],
        ['>Existing Allocations</h3>', '>Adresses existantes</h3>'],
        ['<th>IP Address <i', '<th>Adresse IP <i'],
        ['<th>IP Alias</th>', '<th>Alias IP</th>'],
        ['<th>Assigned To</th>', '<th>Attribuée à</th>'],
        ['aria-expanded="false">Mass Actions <span class="caret">', 'aria-expanded="false">Actions groupées <span class="caret">'],
        ['data-action="selective-deletion">Delete <i', 'data-action="selective-deletion">Supprimer <i'],
        ['placeholder="none"', 'placeholder="aucun"'],
        ['>Assign New Allocations</h3>', '>Ajouter des adresses</h3>'],
        ['class="control-label">IP Address</label>', 'class="control-label">Adresse IP</label>'],
        ['>Enter an IP address to assign ports to here.</p>', '>Adresse IP à laquelle attribuer les ports.</p>'],
        ['class="control-label">IP Alias</label>', 'class="control-label">Alias IP</label>'],
        ['>If you would like to assign a default alias to these allocations enter it here.</p>', '>Alias attribué par défaut à ces adresses (facultatif).</p>'],
        ['>Enter individual ports or port ranges here separated by commas or spaces.</p>', '>Ports individuels ou plages de ports, séparés par des virgules ou des espaces.</p>'],
        ['pull-right">Submit</button>', 'pull-right">Valider</button>'],
        ['aria-label="Close"', 'aria-label="Fermer"'],
        ['>Delete Allocations for IP Block</h4>', '>Supprimer les adresses d’un bloc IP</h4>'],
        ['data-dismiss="modal">Close</button>', 'data-dismiss="modal">Fermer</button>'],
        ['class="btn btn-danger">Delete Allocations</button>', 'class="btn btn-danger">Supprimer les adresses</button>'],
        ["text: 'Are you sure you want to delete this allocation?'", "text: 'Veux-tu vraiment supprimer cette adresse ?'"],
        ["confirmButtonText: 'Delete'", "confirmButtonText: 'Supprimer'"],
        ["title: 'Port Deleted!'", "title: 'Port supprimé !'"],
        ["title: 'Whoops!'", "title: 'Oups !'"],
        [
            "text: 'Are you sure you want to delete the following allocations: ' + formattedItems + '?'",
            "text: 'Veux-tu vraiment supprimer les adresses suivantes : ' + formattedItems + ' ?'",
        ],
        ["title: 'Allocations Deleted'", "title: 'Adresses supprimées'"],
        [
            "text: 'An error occurred while attempting to delete these allocations. Please try again.'",
            "text: 'Une erreur est survenue lors de la suppression de ces adresses. Réessaie.'",
        ],
        ["text: 'Please select allocation(s) to delete.'", "text: 'Sélectionne la ou les adresses à supprimer.'"],
    ],
};
