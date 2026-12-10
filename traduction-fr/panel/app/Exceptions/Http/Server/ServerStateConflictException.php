<?php

namespace Pterodactyl\Exceptions\Http\Server;

use Pterodactyl\Models\Server;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class ServerStateConflictException extends ConflictHttpException
{
    /**
     * Exception thrown when the server is in an unsupported state for API access or
     * certain operations within the codebase.
     */
    public function __construct(Server $server, ?\Throwable $previous = null)
    {
        $message = 'Ce serveur est dans un état non pris en charge, réessaie plus tard.';
        if ($server->isSuspended()) {
            $message = 'Ce serveur est suspendu : cette fonctionnalité est indisponible.';
        } elseif ($server->node->isUnderMaintenance()) {
            $message = 'Le nœud de ce serveur est en maintenance : cette fonctionnalité est indisponible.';
        } elseif (!$server->isInstalled()) {
            $message = 'Ce serveur n’a pas encore terminé son installation, réessaie plus tard.';
        } elseif ($server->status === Server::STATUS_RESTORING_BACKUP) {
            $message = 'Ce serveur est en cours de restauration d’une sauvegarde, réessaie plus tard.';
        } elseif (!is_null($server->transfer)) {
            $message = 'Ce serveur est en cours de transfert vers une autre machine, réessaie plus tard.';
        }

        parent::__construct($message, $previous);
    }
}
