<?php

/**
 * Textes du journal d'activité (affichés dans l'espace client et l'admin).
 * Les clés _one / _other / _many gèrent le singulier et le pluriel.
 */
return [
    'auth' => [
        'fail' => 'Échec de connexion',
        'success' => 'Connexion réussie',
        'password-reset' => 'Mot de passe réinitialisé',
        'reset-password' => 'Demande de réinitialisation du mot de passe',
        'checkpoint' => 'Double authentification demandée',
        'recovery-token' => 'Code de récupération de double authentification utilisé',
        'token' => 'Double authentification validée',
        'ip-blocked' => 'Requête bloquée depuis une adresse IP non autorisée pour :identifier',
        'sftp' => [
            'fail' => 'Échec de connexion SFTP',
        ],
    ],
    'user' => [
        'user' => [
            'create' => 'Création du nouvel utilisateur :email',
        ],
        'account' => [
            'email-changed' => 'Adresse e-mail changée de :old à :new',
            'password-changed' => 'Mot de passe modifié',
        ],
        'api-key' => [
            'create' => 'Création de la clé API :identifier',
            'delete' => 'Suppression de la clé API :identifier',
        ],
        'ssh-key' => [
            'create' => 'Ajout de la clé SSH :fingerprint au compte',
            'delete' => 'Retrait de la clé SSH :fingerprint du compte',
        ],
        'two-factor' => [
            'create' => 'Double authentification activée',
            'delete' => 'Double authentification désactivée',
        ],
    ],
    'server' => [
        'reinstall' => 'Serveur réinstallé',
        'console' => [
            'command' => 'Commande « :command » exécutée sur le serveur',
        ],
        'power' => [
            'start' => 'Serveur démarré',
            'stop' => 'Serveur arrêté',
            'restart' => 'Serveur redémarré',
            'kill' => 'Processus du serveur tué',
        ],
        'backup' => [
            'download' => 'Téléchargement de la sauvegarde :name',
            'delete' => 'Suppression de la sauvegarde :name',
            'restore' => 'Restauration de la sauvegarde :name (fichiers supprimés : :truncate)',
            'restore-complete' => 'Restauration de la sauvegarde :name terminée',
            'restore-failed' => 'Échec de la restauration de la sauvegarde :name',
            'start' => 'Lancement de la sauvegarde :name',
            'complete' => 'Sauvegarde :name marquée comme terminée',
            'fail' => 'Sauvegarde :name marquée comme échouée',
            'lock' => 'Verrouillage de la sauvegarde :name',
            'unlock' => 'Déverrouillage de la sauvegarde :name',
        ],
        'database' => [
            'create' => 'Création de la base de données :name',
            'rotate-password' => 'Nouveau mot de passe généré pour la base de données :name',
            'delete' => 'Suppression de la base de données :name',
        ],
        'file' => [
            'compress_one' => 'Compression de :directory:files.0',
            'compress_other' => 'Compression de :count fichiers dans :directory',
            'compress_many' => 'Compression de :count fichiers dans :directory',
            'read' => 'Consultation du contenu de :file',
            'copy' => 'Copie de :file',
            'create-directory' => 'Création du dossier :directory:name',
            'decompress' => 'Décompression de :files dans :directory',
            'delete_one' => 'Suppression de :directory:files.0',
            'delete_other' => 'Suppression de :count fichiers dans :directory',
            'delete_many' => 'Suppression de :count fichiers dans :directory',
            'download' => 'Téléchargement de :file',
            'pull' => 'Téléchargement d’un fichier distant depuis :url vers :directory',
            'rename_one' => 'Renommage de :directory:files.0.from en :directory:files.0.to',
            'rename_other' => 'Renommage de :count fichiers dans :directory',
            'rename_many' => 'Renommage de :count fichiers dans :directory',
            'write' => 'Modification du contenu de :file',
            'upload' => 'Début d’un envoi de fichier',
            'uploaded' => 'Envoi de :directory:file',
        ],
        'sftp' => [
            'denied' => 'Accès SFTP bloqué faute de permissions',
            'create_one' => 'Création de :files.0',
            'create_other' => 'Création de :count nouveaux fichiers',
            'create_many' => 'Création de :count nouveaux fichiers',
            'write_one' => 'Modification du contenu de :files.0',
            'write_other' => 'Modification du contenu de :count fichiers',
            'write_many' => 'Modification du contenu de :count fichiers',
            'delete_one' => 'Suppression de :files.0',
            'delete_other' => 'Suppression de :count fichiers',
            'delete_many' => 'Suppression de :count fichiers',
            'create-directory_one' => 'Création du dossier :files.0',
            'create-directory_other' => 'Création de :count dossiers',
            'create-directory_many' => 'Création de :count dossiers',
            'rename_one' => 'Renommage de :files.0.from en :files.0.to',
            'rename_other' => 'Renommage ou déplacement de :count fichiers',
            'rename_many' => 'Renommage ou déplacement de :count fichiers',
        ],
        'allocation' => [
            'create' => 'Ajout de :allocation au serveur',
            'notes' => 'Notes de :allocation modifiées de « :old » à « :new »',
            'primary' => ':allocation définie comme allocation principale du serveur',
            'delete' => 'Suppression de l’allocation :allocation',
        ],
        'schedule' => [
            'create' => 'Création de la tâche planifiée :name',
            'update' => 'Modification de la tâche planifiée :name',
            'execute' => 'Exécution manuelle de la tâche planifiée :name',
            'delete' => 'Suppression de la tâche planifiée :name',
        ],
        'task' => [
            'create' => 'Ajout d’une action « :action » à la tâche planifiée :name',
            'update' => 'Modification de l’action « :action » de la tâche planifiée :name',
            'delete' => 'Suppression d’une action de la tâche planifiée :name',
        ],
        'settings' => [
            'rename' => 'Serveur renommé de :old en :new',
            'description' => 'Description du serveur modifiée de :old à :new',
        ],
        'startup' => [
            'edit' => 'Variable :variable modifiée de « :old » à « :new »',
            'image' => 'Image Docker du serveur modifiée de :old à :new',
        ],
        'subuser' => [
            'create' => 'Ajout de :email comme sous-utilisateur',
            'update' => 'Modification des permissions du sous-utilisateur :email',
            'delete' => 'Retrait du sous-utilisateur :email',
        ],
    ],
];
