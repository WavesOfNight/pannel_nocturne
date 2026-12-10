// Textes écrits en dur dans le code PHP : alertes de l'admin, messages d'erreur renvoyés à
// l'interface (affichés tels quels par le client) et e-mails envoyés par le panel.
// Les textes français n'utilisent que l'apostrophe typographique ’ : aucune chaîne PHP à échapper.
const { ligne } = require('./_outils');
const C = 'app/Http/Controllers/';
const E = 'app/Exceptions/';
const N = 'app/Notifications/';

// Enveloppe une phrase dans ses guillemets simples PHP pour éviter les correspondances partielles.
const q = (en, fr) => [`'${en}'`, `'${fr}'`];

// Les messages destinés à Wings (API « remote ») restent en anglais : personne ne les lit dans l'interface.
const MOUNT_UPDATED = q('Mount was updated successfully.', 'Montage mis à jour.');

module.exports = {
    // ── Pages HTML : langue déclarée au navigateur (évite la proposition de traduction automatique).
    'resources/views/templates/wrapper.blade.php': [['<html>', '<html lang="fr">']],
    'resources/views/layouts/admin.blade.php': [['<html>', '<html lang="fr">']],
    'resources/views/vendor/notifications/email.blade.php': [['<html>', '<html lang="fr">']],

    // ── Alertes de l'administration.
    [C + 'Admin/ApiController.php']: [
        q('A new application API key has been generated for your account.', 'Une nouvelle clé API d’application a été générée pour ton compte.'),
    ],
    [C + 'Admin/DatabaseController.php']: [
        q(
            'There was an error while trying to connect to the host or while executing a query: "%s"',
            'Erreur lors de la connexion à l’hôte ou de l’exécution d’une requête : « %s »'
        ),
        q('Successfully created a new database host on the system.', 'Nouvel hôte de bases de données créé.'),
        q('Database host was updated successfully.', 'Hôte de bases de données mis à jour.'),
        q('The requested database host has been deleted from the system.', 'L’hôte de bases de données a été supprimé.'),
    ],
    [C + 'Admin/LocationController.php']: [
        q('Location was created successfully.', 'Emplacement créé.'),
        q('Location was updated successfully.', 'Emplacement mis à jour.'),
    ],
    [C + 'Admin/MountController.php']: [q('Mount was created successfully.', 'Montage créé.'), MOUNT_UPDATED],
    [C + 'Admin/ServersController.php']: [
        q('Mount was added successfully.', 'Montage ajouté au serveur.'),
        q('Mount was removed successfully.', 'Montage retiré du serveur.'),
    ],
    [C + 'Admin/Settings/AdvancedController.php']: [
        q(
            'Advanced settings have been updated successfully and the queue worker was restarted to apply these changes.',
            'Paramètres avancés enregistrés ; le gestionnaire de file d’attente a été redémarré pour les appliquer.'
        ),
    ],
    [C + 'Admin/Settings/IndexController.php']: [
        q(
            'Panel settings have been updated successfully and the queue worker was restarted to apply these changes.',
            'Paramètres du panel enregistrés ; le gestionnaire de file d’attente a été redémarré pour les appliquer.'
        ),
    ],
    [C + 'Admin/Settings/MailController.php']: [
        q(
            'This feature is only available if SMTP is the selected email driver for the Panel.',
            'Cette fonctionnalité n’est disponible que si SMTP est le pilote d’e-mail choisi pour le panel.'
        ),
    ],
    [C + 'Admin/Servers/ServerViewController.php']: [
        q(
            'This server is in a failed install state and cannot be recovered. Please delete and re-create the server.',
            'L’installation de ce serveur a échoué et il ne peut pas être récupéré. Supprime-le puis recrée-le.'
        ),
    ],

    // Noms des champs cités dans les messages de validation des paramètres.
    'app/Http/Requests/Admin/Settings/BaseSettingsFormRequest.php': [
        ["=> 'Company Name',", "=> 'Nom de l’entreprise',"],
        ["=> 'Require 2-Factor Authentication',", "=> 'Double authentification obligatoire',"],
        ["=> 'Default Language',", "=> 'Langue par défaut',"],
    ],
    'app/Http/Requests/Admin/Settings/AdvancedSettingsFormRequest.php': [
        ["=> 'reCAPTCHA Enabled',", "=> 'reCAPTCHA activé',"],
        ["=> 'reCAPTCHA Secret Key',", "=> 'Clé secrète reCAPTCHA',"],
        ["=> 'reCAPTCHA Website Key',", "=> 'Clé de site reCAPTCHA',"],
        ["=> 'HTTP Request Timeout',", "=> 'Délai des requêtes HTTP',"],
        ["=> 'HTTP Connection Timeout',", "=> 'Délai de connexion HTTP',"],
        ["=> 'Auto Create Allocations Enabled',", "=> 'Création automatique d’adresses',"],
        ["=> 'Starting Port',", "=> 'Port de début',"],
        ["=> 'Ending Port',", "=> 'Port de fin',"],
    ],

    // ── Erreurs renvoyées à l'interface client.
    [C + 'Api/Client/ApiKeyController.php']: [
        q('You have reached the account limit for number of API keys.', 'Tu as atteint le nombre maximal de clés API pour ton compte.'),
    ],
    [C + 'Api/Client/TwoFactorController.php']: [
        q('Two-factor authentication is already enabled on this account.', 'La double authentification est déjà activée sur ce compte.'),
        q('The password provided was not valid.', 'Le mot de passe fourni n’est pas valide.'),
    ],
    [C + 'Api/Client/Servers/BackupController.php']: [
        q(
            'The backup requested references an unknown disk driver type and cannot be downloaded.',
            'Cette sauvegarde utilise un type de stockage inconnu et ne peut pas être téléchargée.'
        ),
        q(
            'This server is not currently in a state that allows for a backup to be restored.',
            'L’état actuel de ce serveur ne permet pas de restaurer une sauvegarde.'
        ),
        q(
            'This backup cannot be restored at this time: not completed or failed.',
            'Cette sauvegarde ne peut pas être restaurée pour l’instant : elle est incomplète ou a échoué.'
        ),
    ],
    [C + 'Api/Client/Servers/DatabaseController.php']: [
        q(
            'Cannot create additional databases on this server: limit has been reached.',
            'Impossible de créer d’autres bases de données sur ce serveur : la limite est atteinte.'
        ),
    ],
    [C + 'Api/Client/Servers/NetworkAllocationController.php']: [
        q(
            'Cannot assign additional allocations to this server: limit has been reached.',
            'Impossible d’attribuer d’autres adresses à ce serveur : la limite est atteinte.'
        ),
        q(
            'You cannot delete allocations for this server: no allocation limit is set.',
            'Tu ne peux pas supprimer d’adresses sur ce serveur : aucune limite d’adresses n’est définie.'
        ),
        q('You cannot delete the primary allocation for this server.', 'Tu ne peux pas supprimer l’adresse principale de ce serveur.'),
    ],
    [C + 'Api/Client/Servers/ScheduleController.php']: [
        q('The cron data provided does not evaluate to a valid expression.', 'Les valeurs cron fournies ne forment pas une expression valide.'),
    ],
    [C + 'Api/Client/Servers/ScheduleTaskController.php']: [
        q('You do not have permission to perform this action.', 'Tu n’as pas la permission d’effectuer cette action.'),
    ],
    [C + 'Api/Client/Servers/SettingsController.php']: [
        q(
            "This server\\'s Docker image has been manually set by an administrator and cannot be updated.",
            'L’image Docker de ce serveur a été définie manuellement par un administrateur et ne peut pas être modifiée.'
        ),
    ],
    [C + 'Api/Client/Servers/StartupController.php']: [
        q('The environment variable you are trying to edit does not exist.', 'La variable d’environnement que tu essaies de modifier n’existe pas.'),
        q('The environment variable you are trying to edit is read-only.', 'La variable d’environnement que tu essaies de modifier est en lecture seule.'),
    ],
    [C + 'Api/Client/Servers/WebsocketController.php']: [
        q(
            "You do not have permission to connect to this server\\'s websocket.",
            'Tu n’as pas la permission de te connecter au WebSocket de ce serveur.'
        ),
        q('You do not have permission to view server transfer logs.', 'Tu n’as pas la permission de voir les journaux de transfert du serveur.'),
    ],
    'app/Http/Requests/Api/Client/Servers/Subusers/SubuserRequest.php': [
        q(
            'Cannot assign permissions to a subuser that your account does not actively possess.',
            'Impossible d’attribuer à un sous-utilisateur des permissions que ton compte ne possède pas.'
        ),
    ],
    'app/Http/Requests/Api/Client/Servers/Schedules/ViewScheduleRequest.php': [
        q('The requested resource does not exist on the system.', 'La ressource demandée n’existe pas sur le système.'),
    ],
    'app/Http/Middleware/Api/Client/Server/ResourceBelongsToServer.php': [
        q('The requested resource was not found for this server.', 'La ressource demandée est introuvable pour ce serveur.'),
    ],
    'app/Http/Middleware/Api/Client/RequireClientApiKey.php': [
        q(
            'You are attempting to use an application API key on an endpoint that requires a client API key.',
            'Tu utilises une clé API d’application sur un point d’accès qui exige une clé API client.'
        ),
    ],
    'app/Http/Middleware/Api/Application/AuthenticateApplicationUser.php': [
        q('This account does not have permission to access the API.', 'Ce compte n’a pas la permission d’accéder à l’API.'),
    ],
    'app/Http/Middleware/Api/AuthenticateIPAccess.php': [
        ["'This IP address ('", "'Cette adresse IP ('"],
        ["') does not have permission to access the API using these credentials.'", "') n’a pas la permission d’accéder à l’API avec ces identifiants.'"],
    ],

    // ── Services (admin et client).
    'app/Services/Schedules/ProcessScheduleService.php': [
        q(
            'Cannot process schedule for task execution: no tasks are registered.',
            'Impossible d’exécuter cette tâche planifiée : aucune action n’est définie.'
        ),
    ],
    'app/Services/Servers/BuildModificationService.php': [
        q(
            'The requested default allocation is not currently assigned to this server.',
            'L’adresse principale demandée n’est pas attribuée à ce serveur.'
        ),
        q(
            'You are attempting to delete the default allocation for this server but there is no fallback allocation to use.',
            'Tu essaies de supprimer l’adresse principale de ce serveur, mais aucune autre adresse ne peut la remplacer.'
        ),
    ],
    'app/Services/Servers/SuspensionService.php': [
        q(
            'Cannot toggle suspension status on a server that is currently being transferred.',
            'Impossible de modifier la suspension d’un serveur en cours de transfert.'
        ),
    ],
    'app/Services/Eggs/EggParserService.php': [
        q('The selected file is not valid and cannot be imported.', 'Le fichier choisi n’est pas valide et ne peut pas être importé.'),
        q('The JSON file provided is not in a format that can be recognized.', 'Le format du fichier JSON fourni n’est pas reconnu.'),
    ],
    'app/Services/Eggs/Variables/VariableCreationService.php': [
        q(
            'Cannot use the protected name %s for this environment variable.',
            'Le nom %s est réservé et ne peut pas être utilisé pour cette variable d’environnement.'
        ),
    ],
    'app/Services/Databases/DatabaseManagementService.php': [
        q('A database with that name already exists for this server.', 'Une base de données portant ce nom existe déjà pour ce serveur.'),
    ],

    // ── Classes d'exception.
    [E + 'Handler.php']: [
        q(
            'An unexpected error was encountered while processing this request, please try again.',
            'Une erreur inattendue est survenue lors du traitement de cette requête, réessaie.'
        ),
        q('The requested resource could not be found on the server.', 'La ressource demandée est introuvable sur le serveur.'),
    ],
    [E + 'Http/Connection/DaemonConnectionException.php']: [
        q(
            'Could not establish a connection to the machine running this server. Please try again.',
            'Impossible de se connecter à la machine qui héberge ce serveur. Réessaie.'
        ),
        q(
            'There was an error while communicating with the machine running this server. This error has been logged, please try again. (code: %s) (request_id: %s)',
            'Erreur de communication avec la machine qui héberge ce serveur. L’erreur a été journalisée, réessaie. (code : %s) (request_id : %s)'
        ),
        q('An error occurred on the remote host: %s. (request id: %s)', 'Une erreur est survenue sur la machine distante : %s. (request id : %s)'),
    ],
    [E + 'Http/Server/FileSizeTooLargeException.php']: [
        q(
            'The file you are attempting to open is too large to view in the file editor.',
            'Le fichier que tu essaies d’ouvrir est trop volumineux pour l’éditeur de fichiers.'
        ),
    ],
    [E + 'Http/Server/ServerStateConflictException.php']: [
        q('This server is currently in an unsupported state, please try again later.', 'Ce serveur est dans un état non pris en charge, réessaie plus tard.'),
        q(
            'This server is currently suspended and the functionality requested is unavailable.',
            'Ce serveur est suspendu : cette fonctionnalité est indisponible.'
        ),
        q(
            'The node of this server is currently under maintenance and the functionality requested is unavailable.',
            'Le nœud de ce serveur est en maintenance : cette fonctionnalité est indisponible.'
        ),
        q(
            'This server has not yet completed its installation process, please try again later.',
            'Ce serveur n’a pas encore terminé son installation, réessaie plus tard.'
        ),
        q('This server is currently restoring from a backup, please try again later.', 'Ce serveur est en cours de restauration d’une sauvegarde, réessaie plus tard.'),
        q(
            'This server is currently being transferred to a new machine, please try again later.',
            'Ce serveur est en cours de transfert vers une autre machine, réessaie plus tard.'
        ),
    ],
    [E + 'Service/Allocation/AutoAllocationNotEnabledException.php']: [
        q('Server auto-allocation is not enabled for this instance.', 'L’attribution automatique d’adresses n’est pas activée sur ce panel.'),
    ],
    [E + 'Service/Allocation/NoAutoAllocationSpaceAvailableException.php']: [
        q(
            'Cannot assign additional allocation: no more space available on node.',
            'Impossible d’attribuer une adresse supplémentaire : plus aucune place disponible sur le nœud.'
        ),
    ],
    [E + 'Service/Backup/BackupLockedException.php']: [
        q('Cannot delete a backup that is marked as locked.', 'Impossible de supprimer une sauvegarde verrouillée.'),
    ],
    [E + 'Service/Backup/TooManyBackupsException.php']: [
        q(
            'Cannot create a new backup, this server has reached its limit of %d backups.',
            'Impossible de créer une sauvegarde : ce serveur a atteint sa limite de %d sauvegardes.'
        ),
    ],
    [E + 'Service/Database/DatabaseClientFeatureNotEnabledException.php']: [
        q('Client database creation is not enabled in this Panel.', 'La création de bases de données par les clients n’est pas activée sur ce panel.'),
    ],
    [E + 'Service/Database/NoSuitableDatabaseHostException.php']: [
        q('No database host was found that meets the requirements for this server.', 'Aucun hôte de bases de données ne correspond aux besoins de ce serveur.'),
    ],
    [E + 'Service/Database/TooManyDatabasesException.php']: [
        q(
            'Operation aborted: creating a new database would put this server over the defined limit.',
            'Opération annulée : une nouvelle base de données ferait dépasser la limite de ce serveur.'
        ),
    ],
    [E + 'Service/User/TwoFactorAuthenticationTokenInvalid.php']: [
        q('The provided two-factor authentication token was not valid.', 'Le code de double authentification fourni n’est pas valide.'),
    ],

    // ── E-mails (le gabarit commun est traduit dans 10-admin-structure.js).
    [N + 'AccountCreated.php']: [
        ligne(
            "->greeting('Hello ' . $this->user->name . '!')",
            "->subject('Ton compte a été créé')\n->greeting('Bonjour ' . $this->user->name . ' !')"
        ),
        ["'You are receiving this email because an account has been created for you on '", "'Tu reçois cet e-mail car un compte vient d’être créé pour toi sur '"],
        ["'Username: '", "'Nom d’utilisateur : '"],
        ["'Email: '", "'E-mail : '"],
        ["'Setup Your Account'", "'Configurer mon compte'"],
    ],
    [N + 'AddedToServer.php']: [
        ligne(
            "->greeting('Hello ' . $this->server->user . '!')",
            "->subject('Tu as été ajouté à un serveur')\n->greeting('Bonjour ' . $this->server->user . ' !')"
        ),
        q(
            'You have been added as a subuser for the following server, allowing you certain control over the server.',
            'Tu as été ajouté comme sous-utilisateur du serveur suivant, avec certains droits de gestion.'
        ),
        ["'Server Name: '", "'Nom du serveur : '"],
        ["'Visit Server'", "'Ouvrir le serveur'"],
    ],
    [N + 'MailTested.php']: [
        ["'Pterodactyl Test Message'", "'Message de test du panel'"],
        ["'Hello ' . $this->user->name . '!'", "'Bonjour ' . $this->user->name . ' !'"],
        [
            "'This is a test of the Pterodactyl mail system. You\\'re good to go!'",
            "'Ceci est un test de l’envoi d’e-mails du panel. Tout fonctionne !'",
        ],
    ],
    [N + 'RemovedFromServer.php']: [
        ligne(
            "->greeting('Hello ' . $this->server->user . '.')",
            "->subject('Tu as été retiré d’un serveur')\n->greeting('Bonjour ' . $this->server->user . ',')"
        ),
        q('You have been removed as a subuser for the following server.', 'Tu as été retiré des sous-utilisateurs du serveur suivant.'),
        ["'Server Name: '", "'Nom du serveur : '"],
        ["'Visit Panel'", "'Ouvrir le panel'"],
    ],
    [N + 'SendPasswordReset.php']: [
        ["'Reset Password'", "'Réinitialiser le mot de passe'"],
        q(
            'You are receiving this email because we received a password reset request for your account.',
            'Tu reçois cet e-mail car une réinitialisation du mot de passe a été demandée pour ton compte.'
        ),
        q(
            'If you did not request a password reset, no further action is required.',
            'Si tu n’es pas à l’origine de cette demande, tu n’as rien à faire.'
        ),
    ],
    [N + 'ServerInstalled.php']: [
        ligne(
            "->greeting('Hello ' . $this->user->username . '.')",
            "->subject('Ton serveur est prêt')\n->greeting('Bonjour ' . $this->user->username . ',')"
        ),
        q('Your server has finished installing and is now ready for you to use.', 'L’installation de ton serveur est terminée : il est prêt à être utilisé.'),
        ["'Server Name: '", "'Nom du serveur : '"],
        ["'Login and Begin Using'", "'Me connecter et commencer'"],
    ],
};
