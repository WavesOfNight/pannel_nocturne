// Serveur : bases de données, réseau, paramètres, démarrage.
const S = 'resources/scripts/components/server/';

module.exports = {
    [S + 'databases/CreateDatabaseButton.tsx']: [
        ["'A database name must be provided.'", "'Saisis un nom de base de données.'"],
        ["'Database name must be at least 3 characters.'", "'Le nom de la base doit contenir au moins 3 caractères.'"],
        ["'Database name must not exceed 48 characters.'", "'Le nom de la base ne doit pas dépasser 48 caractères.'"],
        [
            "'Database name should only contain alphanumeric characters, underscores, dashes, and/or periods.'",
            "'Le nom de la base ne peut contenir que des lettres, des chiffres, des tirets bas, des tirets et des points.'",
        ],
        ["'A valid host address must be provided.'", "'Saisis une adresse d’hôte valide.'"],
        ['>Create new database</h2>', '>Créer une base de données</h2>'],
        ["label={'Database Name'}", "label={'Nom de la base'}"],
        ["description={'A descriptive name for your database instance.'}", "description={'Un nom explicite pour ta base de données.'}"],
        ["label={'Connections From'}", "label={'Connexions autorisées depuis'}"],
        [
            "'Where connections should be allowed from. Leave blank to allow connections from anywhere.'",
            "'D’où les connexions sont autorisées. Laisse vide pour les autoriser depuis n’importe où.'",
        ],
        ['\n                                    Cancel\n', '\n                                    Annuler\n'],
        ['\n                                    Create Database\n', '\n                                    Créer la base\n'],
        ['>New Database</Button>', '>Nouvelle base de données</Button>'],
    ],
    [S + 'databases/DatabaseRow.tsx']: [
        [".required('The database name must be provided.')", ".required('Saisis le nom de la base de données.')"],
        [
            "            .oneOf([database.name.split('_', 2)[1], database.name], 'The database name must be provided.'),",
            "            .oneOf(\n                [database.name.split('_', 2)[1], database.name],\n                'Le nom saisi ne correspond pas à la base de données.'\n            ),",
        ],
        ['>Confirm database deletion</h2>', '>Confirmer la suppression de la base</h2>'],
        [
            '                            Deleting a database is a permanent action, it cannot be undone. This will permanently delete\n                            the <strong>{database.name}</strong> database and remove all associated data.\n',
            '                            La suppression d’une base de données est définitive et irréversible. La base{\' \'}\n                            <strong>{database.name}</strong> et toutes ses données seront supprimées.\n',
        ],
        ["label={'Confirm Database Name'}", "label={'Confirme le nom de la base'}"],
        ["description={'Enter the database name to confirm deletion.'}", "description={'Saisis le nom de la base pour confirmer la suppression.'}"],
        ['\n                                    Cancel\n', '\n                                    Annuler\n'],
        ['\n                                    Delete Database\n', '\n                                    Supprimer la base\n'],
        ['>Database connection details</h3>', '>Informations de connexion</h3>'],
        ['<Label>Endpoint</Label>', '<Label>Adresse</Label>'],
        ['<Label>Connections from</Label>', '<Label>Connexions depuis</Label>'],
        ['<Label>Username</Label>', '<Label>Nom d’utilisateur</Label>'],
        ['<Label>Password</Label>', '<Label>Mot de passe</Label>'],
        ['<Label>JDBC Connection String</Label>', '<Label>Chaîne de connexion JDBC</Label>'],
        ['\n                        Close\n', '\n                        Fermer\n'],
        ['select-none`}>Endpoint</p>', 'select-none`}>Adresse</p>'],
        ['select-none`}>Connections from</p>', 'select-none`}>Connexions depuis</p>'],
        ['select-none`}>Username</p>', 'select-none`}>Utilisateur</p>'],
    ],
    [S + 'databases/DatabasesContainer.tsx']: [
        ["title={'Databases'}", "title={'Bases de données'}"],
        ["'It looks like you have no databases.'", "'Tu n’as aucune base de données.'"],
        ["'Databases cannot be created for this server.'", "'Impossible de créer des bases de données pour ce serveur.'"],
        [
            '                                        {databases.length} of {databaseLimit} databases have been allocated to this\n                                        server.\n',
            '                                        {databases.length} base(s) de données utilisée(s) sur {databaseLimit} pour ce\n                                        serveur.\n',
        ],
    ],
    [S + 'databases/RotatePasswordButton.tsx']: [
        ["title: 'Error'", "title: 'Erreur'"],
        ['\n            Rotate Password\n', '\n            Changer le mot de passe\n'],
    ],
    [S + 'network/AllocationRow.tsx']: [
        ["allocation.alias ? 'Hostname' : 'IP Address'", "allocation.alias ? 'Nom d’hôte' : 'Adresse IP'"],
        ["placeholder={'Notes'}", "placeholder={'Remarques'}"],
        ['\n                        Primary\n', '\n                        Principale\n'],
        ['\n                                Make Primary\n', '\n                                Définir comme principale\n'],
    ],
    [S + 'network/DeleteAllocationButton.tsx']: [
        ["title={'Remove Allocation'}", "title={'Retirer l’adresse'}"],
        ["confirm={'Delete'}", "confirm={'Supprimer'}"],
        ['This allocation will be immediately removed from your server.', 'Cette adresse sera immédiatement retirée de ton serveur.'],
    ],
    [S + 'network/NetworkContainer.tsx']: [
        ["title={'Network'}", "title={'Réseau'}"],
        [
            '                                    You are currently using {data.length} of {allocationLimit} allowed allocations for\n                                    this server.\n',
            '                                    Tu utilises actuellement {data.length} adresse(s) sur les {allocationLimit}\n                                    autorisées pour ce serveur.\n',
        ],
        ['\n                                        Create Allocation\n', '\n                                        Ajouter une adresse\n'],
    ],
    [S + 'settings/ReinstallServerBox.tsx']: [
        ["message: 'Your server has begun the reinstallation process.'", "message: 'La réinstallation de ton serveur a commencé.'"],
        ["<TitledGreyBox title={'Reinstall Server'}>", "<TitledGreyBox title={'Réinstaller le serveur'}>"],
        [
            '                    Reinstalling this server has been disabled because it is configured to skip its egg&apos;s install\n                    script. If you would like to reinstall this server, contact a server administrator.\n',
            '                    La réinstallation est désactivée car ce serveur est configuré pour ignorer le script d’installation\n                    de son egg. Pour réinstaller ce serveur, contacte un administrateur.\n',
        ],
        ["<TitledGreyBox title={'Reinstall Server'} css=", "<TitledGreyBox title={'Réinstaller le serveur'} css="],
        ["title={'Confirm server reinstallation'}", "title={'Confirmer la réinstallation'}"],
        ["confirm={'Yes, reinstall server'}", "confirm={'Oui, réinstaller'}"],
        [
            '                Your server will be stopped and some files may be deleted or modified during this process, are you sure\n                you wish to continue?\n',
            '                Ton serveur va être arrêté et certains fichiers pourraient être supprimés ou modifiés pendant\n                l’opération. Veux-tu vraiment continuer ?\n',
        ],
        [
            '                Reinstalling your server will stop it, and then re-run the installation script that initially set it\n                up.&nbsp;\n',
            '                La réinstallation arrête ton serveur puis relance le script d’installation qui l’a configuré à\n                l’origine.&nbsp;\n',
        ],
        [
            '                    Some files may be deleted or modified during this process, please back up your data before\n                    continuing.\n',
            '                    Certains fichiers pourraient être supprimés ou modifiés pendant l’opération : sauvegarde tes données\n                    avant de continuer.\n',
        ],
        ['\n                    Reinstall Server\n', '\n                    Réinstaller le serveur\n'],
    ],
    [S + 'settings/RenameServerBox.tsx']: [
        ["title={'Change Server Details'}", "title={'Informations du serveur'}"],
        ["label={'Server Name'}", "label={'Nom du serveur'}"],
        ['<Label>Server Description</Label>', '<Label>Description du serveur</Label>'],
        ["<Button type={'submit'}>Save</Button>", "<Button type={'submit'}>Enregistrer</Button>"],
    ],
    [S + 'settings/SettingsContainer.tsx']: [
        ["title={'Settings'}", "title={'Paramètres'}"],
        ["title={'SFTP Details'}", "title={'Accès SFTP'}"],
        ['<Label>Server Address</Label>', '<Label>Adresse du serveur</Label>'],
        ['<Label>Username</Label>', '<Label>Nom d’utilisateur</Label>'],
        [
            '                                            Your SFTP password is the same as the password you use to access this panel.\n',
            '                                            Ton mot de passe SFTP est le même que celui que tu utilises pour te\n                                            connecter à ce panel.\n',
        ],
        ['>Launch SFTP</Button.Text>', '>Ouvrir en SFTP</Button.Text>'],
        ["title={'Debug Information'}", "title={'Informations techniques'}"],
        ['<p>Node</p>', '<p>Nœud</p>'],
        ['<p>Server ID</p>', '<p>Identifiant du serveur</p>'],
    ],
    [S + 'startup/StartupContainer.tsx']: [
        ["title={'Oops!'}", "title={'Oups !'}"],
        ["title={'Startup Settings'}", "title={'Démarrage'}"],
        ["title={'Startup Command'}", "title={'Commande de démarrage'}"],
        ["title={'Docker Image'}", "title={'Image Docker'}"],
        [
            '                                This is an advanced feature allowing you to select a Docker image to use when running\n                                this server instance.\n',
            '                                Fonction avancée : elle te permet de choisir l’image Docker utilisée pour exécuter ce\n                                serveur.\n',
        ],
        [
            '                                    This {"server\'s"} Docker image has been manually set by an administrator and cannot\n                                    be changed through this UI.\n',
            '                                    L’image Docker de ce serveur a été définie manuellement par un administrateur et ne\n                                    peut pas être modifiée ici.\n',
        ],    ],
    [S + 'startup/VariableBox.tsx']: [['mb-1\'>Read Only</span>', 'mb-1\'>Lecture seule</span>']],
};
