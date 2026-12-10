<?php

return [
    'daemon_connection_failed' => 'Une erreur est survenue lors de la communication avec le daemon (code de réponse HTTP/:code). Cette erreur a été enregistrée dans les journaux.',
    'node' => [
        'servers_attached' => 'Un nœud ne peut être supprimé que s’il n’a plus aucun serveur.',
        'daemon_off_config_updated' => 'La configuration du daemon a été mise à jour, mais une erreur est survenue lors de la mise à jour automatique du fichier de configuration sur le daemon. Tu dois mettre à jour manuellement le fichier de configuration (config.yml) pour appliquer ces changements.',
    ],
    'allocations' => [
        'server_using' => 'Un serveur utilise actuellement cette allocation. Une allocation ne peut être supprimée que si aucun serveur ne l’utilise.',
        'too_many_ports' => 'Il n’est pas possible d’ajouter plus de 1000 ports d’un coup dans une même plage.',
        'invalid_mapping' => 'Le mappage fourni pour :port est invalide et n’a pas pu être traité.',
        'cidr_out_of_range' => 'La notation CIDR n’accepte que les masques compris entre /25 et /32.',
        'port_out_of_range' => 'Les ports d’une allocation doivent être supérieurs à 1024 et inférieurs ou égaux à 65535.',
    ],
    'nest' => [
        'delete_has_servers' => 'Un nest auquel des serveurs actifs sont rattachés ne peut pas être supprimé.',
        'egg' => [
            'delete_has_servers' => 'Un egg auquel des serveurs actifs sont rattachés ne peut pas être supprimé.',
            'invalid_copy_id' => 'L’egg choisi pour copier un script n’existe pas, ou copie lui-même un script.',
            'must_be_child' => 'L’option « Copier les paramètres depuis » de cet egg doit désigner un egg du nest sélectionné.',
            'has_children' => 'Cet egg sert de parent à un ou plusieurs autres eggs. Supprime d’abord ces eggs avant de supprimer celui-ci.',
        ],
        'variables' => [
            'env_not_unique' => 'La variable d’environnement :name doit être unique pour cet egg.',
            'reserved_name' => 'La variable d’environnement :name est protégée et ne peut pas être attribuée à une variable.',
            'bad_validation_rule' => 'La règle de validation « :rule » n’est pas une règle valide pour cette application.',
        ],
        'importer' => [
            'json_error' => 'Une erreur est survenue lors de la lecture du fichier JSON : :error.',
            'file_error' => 'Le fichier JSON fourni est invalide.',
            'invalid_json_provided' => 'Le format du fichier JSON fourni n’est pas reconnu.',
        ],
    ],
    'subusers' => [
        'editing_self' => 'Tu ne peux pas modifier ton propre compte de sous-utilisateur.',
        'user_is_owner' => 'Tu ne peux pas ajouter le propriétaire du serveur comme sous-utilisateur de ce serveur.',
        'subuser_exists' => 'Un utilisateur avec cette adresse e-mail est déjà sous-utilisateur de ce serveur.',
    ],
    'databases' => [
        'delete_has_databases' => 'Impossible de supprimer un hôte de bases de données qui contient encore des bases actives.',
    ],
    'tasks' => [
        'chain_interval_too_long' => 'Le délai maximal d’une tâche enchaînée est de 15 minutes.',
    ],
    'locations' => [
        'has_nodes' => 'Impossible de supprimer une localisation à laquelle des nœuds actifs sont rattachés.',
    ],
    'users' => [
        'node_revocation_failed' => 'Échec de la révocation des clés sur le <a href=":link">nœud n° :node</a>. :error',
    ],
    'deployment' => [
        'no_viable_nodes' => 'Aucun nœud ne remplit les conditions demandées pour le déploiement automatique.',
        'no_viable_allocations' => 'Aucune allocation ne remplit les conditions demandées pour le déploiement automatique.',
    ],
    'api' => [
        'resource_not_found' => 'La ressource demandée n’existe pas sur ce serveur.',
    ],
];
