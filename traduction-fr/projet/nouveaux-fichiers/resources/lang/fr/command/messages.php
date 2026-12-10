<?php

return [
    'location' => [
        'no_location_found' => 'Aucune localisation ne correspond au code court fourni.',
        'ask_short' => 'Code court de la localisation',
        'ask_long' => 'Description de la localisation',
        'created' => 'La localisation :name a bien été créée avec l’ID :id.',
        'deleted' => 'La localisation demandée a bien été supprimée.',
    ],
    'user' => [
        'search_users' => 'Saisis un nom d’utilisateur, un ID utilisateur ou une adresse e-mail',
        'select_search_user' => 'ID de l’utilisateur à supprimer (saisis « 0 » pour relancer la recherche)',
        'deleted' => 'L’utilisateur a bien été supprimé du panel.',
        'confirm_delete' => 'Veux-tu vraiment supprimer cet utilisateur du panel ?',
        'no_users_found' => 'Aucun utilisateur ne correspond à cette recherche.',
        'multiple_found' => 'Plusieurs comptes correspondent à cet utilisateur : impossible de le supprimer à cause de l’option --no-interaction.',
        'ask_admin' => 'Cet utilisateur est-il administrateur ?',
        'ask_email' => 'Adresse e-mail',
        'ask_username' => 'Nom d’utilisateur',
        'ask_name_first' => 'Prénom',
        'ask_name_last' => 'Nom',
        'ask_password' => 'Mot de passe',
        'ask_password_tip' => 'Pour créer un compte avec un mot de passe aléatoire envoyé par e-mail à l’utilisateur, relance cette commande (CTRL+C) avec l’option `--no-password`.',
        'ask_password_help' => 'Le mot de passe doit contenir au moins 8 caractères, dont au moins une majuscule et un chiffre.',
        '2fa_help_text' => [
            'Cette commande désactive la double authentification du compte d’un utilisateur si elle est activée. À n’utiliser que pour récupérer un compte dont l’utilisateur est bloqué.',
            'Si ce n’est pas ce que tu voulais faire, appuie sur CTRL+C pour quitter.',
        ],
        '2fa_disabled' => 'La double authentification a été désactivée pour :email.',
    ],
    'schedule' => [
        'output_line' => 'Envoi de la première tâche de `:schedule` (:hash).',
    ],
    'maintenance' => [
        'deleting_service_backup' => 'Suppression du fichier de sauvegarde du service :file.',
    ],
    'server' => [
        'rebuild_failed' => 'La demande de reconstruction de « :name » (n° :id) sur le nœud « :node » a échoué avec l’erreur : :message',
        'reinstall' => [
            'failed' => 'La demande de réinstallation de « :name » (n° :id) sur le nœud « :node » a échoué avec l’erreur : :message',
            'confirm' => 'Tu vas réinstaller un groupe de serveurs. Veux-tu continuer ?',
        ],
        'power' => [
            'confirm' => 'Tu vas effectuer l’action :action sur :count serveurs. Veux-tu continuer ?',
            'action_failed' => 'L’action d’alimentation sur « :name » (n° :id) du nœud « :node » a échoué avec l’erreur : :message',
        ],
    ],
    'environment' => [
        'mail' => [
            'ask_smtp_host' => 'Hôte SMTP (ex. smtp.gmail.com)',
            'ask_smtp_port' => 'Port SMTP',
            'ask_smtp_username' => 'Nom d’utilisateur SMTP',
            'ask_smtp_password' => 'Mot de passe SMTP',
            'ask_mailgun_domain' => 'Domaine Mailgun',
            'ask_mailgun_endpoint' => 'Point d’accès Mailgun',
            'ask_mailgun_secret' => 'Clé secrète Mailgun',
            'ask_mandrill_secret' => 'Clé secrète Mandrill',
            'ask_postmark_username' => 'Clé API Postmark',
            'ask_driver' => 'Quel pilote utiliser pour envoyer les e-mails ?',
            'ask_mail_from' => 'Adresse e-mail d’expédition',
            'ask_mail_name' => 'Nom affiché comme expéditeur',
            'ask_encryption' => 'Méthode de chiffrement à utiliser',
        ],
    ],
];
