<?php

return [
    'validation' => [
        'fqdn_not_resolvable' => 'Le FQDN ou l’adresse IP fournie ne correspond à aucune adresse IP valide.',
        'fqdn_required_for_ssl' => 'Un nom de domaine complet (FQDN) pointant vers une adresse IP publique est nécessaire pour utiliser SSL sur ce nœud.',
    ],
    'notices' => [
        'allocations_added' => 'Les allocations ont bien été ajoutées à ce nœud.',
        'node_deleted' => 'Le nœud a bien été retiré du panel.',
        'location_required' => 'Tu dois configurer au moins une localisation avant de pouvoir ajouter un nœud à ce panel.',
        'node_created' => 'Le nœud a bien été créé. Tu peux configurer automatiquement le daemon sur cette machine depuis l’onglet « Configuration ». Avant d’ajouter des serveurs, tu dois d’abord allouer au moins une adresse IP et un port.',
        'node_updated' => 'Les informations du nœud ont été mises à jour. Si des paramètres du daemon ont changé, redémarre-le pour qu’ils prennent effet.',
        'unallocated_deleted' => 'Tous les ports non attribués de <code>:ip</code> ont été supprimés.',
    ],
];
