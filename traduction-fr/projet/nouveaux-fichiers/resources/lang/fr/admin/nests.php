<?php

return [
    'notices' => [
        'created' => 'Le nest :name a bien été créé.',
        'deleted' => 'Le nest demandé a bien été supprimé du panel.',
        'updated' => 'Les options de configuration du nest ont bien été mises à jour.',
    ],
    'eggs' => [
        'notices' => [
            'imported' => 'Cet egg et ses variables ont bien été importés.',
            'updated_via_import' => 'Cet egg a été mis à jour à partir du fichier fourni.',
            'deleted' => 'L’egg demandé a bien été supprimé du panel.',
            'updated' => 'La configuration de l’egg a bien été mise à jour.',
            'script_updated' => 'Le script d’installation de l’egg a été mis à jour et s’exécutera à chaque installation de serveur.',
            'egg_created' => 'Le nouvel egg a bien été créé. Redémarre les daemons en cours d’exécution pour appliquer ce nouvel egg.',
        ],
    ],
    'variables' => [
        'notices' => [
            'variable_deleted' => 'La variable « :variable » a été supprimée et ne sera plus disponible pour les serveurs une fois reconstruits.',
            'variable_updated' => 'La variable « :variable » a été mise à jour. Reconstruis les serveurs qui l’utilisent pour appliquer les changements.',
            'variable_created' => 'La nouvelle variable a bien été créée et attribuée à cet egg.',
        ],
    ],
];
