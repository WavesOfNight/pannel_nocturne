<?php

namespace Pterodactyl\Boutique\Paiements;

use Illuminate\Contracts\Container\Container;

/**
 * Accès aux moyens de paiement disponibles.
 */
class Passerelles
{
    private const CLASSES = ['stripe' => Stripe::class, 'paypal' => PayPal::class];

    public function __construct(private Container $container)
    {
    }

    public function get(string $code): Passerelle
    {
        if (!array_key_exists($code, self::CLASSES)) {
            throw new PaiementException("Moyen de paiement inconnu : $code");
        }

        return $this->container->make(self::CLASSES[$code]);
    }

    /** @return array<string, Passerelle> moyens proposés au client */
    public function actives(): array
    {
        $liste = [];
        foreach (array_keys(self::CLASSES) as $code) {
            $passerelle = $this->get($code);
            if ($passerelle->estActive()) {
                $liste[$code] = $passerelle;
            }
        }

        return $liste;
    }
}
