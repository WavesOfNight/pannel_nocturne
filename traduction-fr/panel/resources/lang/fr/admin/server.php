<?php

return [
    'exceptions' => [
        'no_new_default_allocation' => 'Tu essaies de supprimer l’allocation par défaut de ce serveur, mais aucune autre allocation n’est disponible pour la remplacer.',
        'marked_as_failed' => 'Ce serveur est marqué comme ayant échoué lors d’une installation précédente. Son état ne peut pas être modifié dans cette situation.',
        'skipping_install_script' => 'Ce serveur est configuré pour ignorer le script d’installation de son egg. La réinstallation n’est pas possible tant que ce réglage est actif.',
        'bad_variable' => 'Erreur de validation sur la variable :name.',
        'daemon_exception' => 'Une erreur est survenue lors de la communication avec le daemon (code de réponse HTTP/:code). Cette erreur a été enregistrée dans les journaux. (identifiant de requête : :request_id)',
        'default_allocation_not_found' => 'L’allocation par défaut demandée est introuvable parmi les allocations de ce serveur.',
    ],
    'alerts' => [
        'startup_changed' => 'La configuration de démarrage de ce serveur a été mise à jour. Si le nest ou l’egg a changé, une réinstallation va avoir lieu maintenant.',
        'server_deleted' => 'Le serveur a bien été supprimé du système.',
        'server_created' => 'Le serveur a bien été créé sur le panel. Laisse quelques minutes au daemon pour terminer son installation.',
        'build_updated' => 'Les ressources de ce serveur ont été mises à jour. Certains changements peuvent nécessiter un redémarrage.',
        'suspension_toggled' => 'L’état de suspension du serveur est maintenant : :status.',
        'rebuild_on_boot' => 'Ce serveur doit reconstruire son conteneur Docker. Cela se fera au prochain démarrage du serveur.',
        'install_toggled' => 'L’état d’installation de ce serveur a été inversé.',
        'server_reinstalled' => 'La réinstallation de ce serveur a été mise en file d’attente et commence maintenant.',
        'details_updated' => 'Les informations du serveur ont bien été mises à jour.',
        'docker_image_updated' => 'L’image Docker par défaut de ce serveur a bien été changée. Un redémarrage est nécessaire pour appliquer ce changement.',
        'node_required' => 'Tu dois configurer au moins un nœud avant de pouvoir ajouter un serveur à ce panel.',
        'transfer_nodes_required' => 'Tu dois configurer au moins deux nœuds pour pouvoir transférer des serveurs.',
        'transfer_started' => 'Le transfert du serveur a commencé.',
        'transfer_not_viable' => 'Le nœud choisi n’a pas assez d’espace disque ou de mémoire disponible pour accueillir ce serveur.',
    ],
];
