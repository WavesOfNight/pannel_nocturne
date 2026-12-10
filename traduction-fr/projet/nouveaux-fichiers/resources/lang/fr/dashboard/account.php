<?php

return [
    'email' => [
        'title' => 'Modifier ton adresse e-mail',
        'updated' => 'Ton adresse e-mail a été mise à jour.',
    ],
    'password' => [
        'title' => 'Changer ton mot de passe',
        'requirements' => 'Ton nouveau mot de passe doit contenir au moins 8 caractères.',
        'updated' => 'Ton mot de passe a été mis à jour.',
    ],
    'two_factor' => [
        'button' => 'Configurer la double authentification',
        'disabled' => 'La double authentification a été désactivée sur ton compte. Aucun code ne te sera plus demandé à la connexion.',
        'enabled' => 'La double authentification est activée sur ton compte ! Désormais, le code généré par ton appareil te sera demandé à chaque connexion.',
        'invalid' => 'Le code fourni est invalide.',
        'setup' => [
            'title' => 'Configurer la double authentification',
            'help' => 'Impossible de scanner le code ? Saisis le code ci-dessous dans ton application :',
            'field' => 'Saisis le code',
        ],
        'disable' => [
            'title' => 'Désactiver la double authentification',
            'field' => 'Saisis le code',
        ],
    ],
];
