<?php

namespace Pterodactyl\Boutique\Paiements;

/**
 * Notification de webhook dont la signature ne correspond pas : elle est refusée (HTTP 400).
 */
class SignatureInvalide extends PaiementException
{
}
