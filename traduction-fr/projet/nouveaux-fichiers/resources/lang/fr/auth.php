<?php

return [
    'sign_in' => 'Se connecter',
    'go_to_login' => 'Aller à la connexion',
    'failed' => 'Aucun compte ne correspond à ces identifiants.',

    'forgot_password' => [
        'label' => 'Mot de passe oublié ?',
        'label_help' => 'Saisis l’adresse e-mail de ton compte pour recevoir les instructions de réinitialisation de ton mot de passe.',
        'button' => 'Récupérer le compte',
    ],

    'reset_password' => [
        'button' => 'Réinitialiser et se connecter',
    ],

    'two_factor' => [
        'label' => 'Code de double authentification',
        'label_help' => 'Ce compte demande une seconde étape d’authentification. Saisis le code généré par ton appareil pour terminer la connexion.',
        'checkpoint_failed' => 'Le code de double authentification est invalide.',
    ],

    'throttle' => 'Trop de tentatives de connexion. Réessaie dans :seconds secondes.',
    'password_requirements' => 'Le mot de passe doit contenir au moins 8 caractères et être propre à ce site.',
    '2fa_must_be_enabled' => 'L’administrateur exige l’activation de la double authentification sur ton compte pour utiliser le panel.',
];
