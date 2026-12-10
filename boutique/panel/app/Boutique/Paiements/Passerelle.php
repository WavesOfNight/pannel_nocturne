<?php

namespace Pterodactyl\Boutique\Paiements;

use Illuminate\Http\Request;
use Pterodactyl\Boutique\Models\Abonnement;

/**
 * Un moyen de paiement (Stripe, PayPal). Chaque passerelle gère un abonnement récurrent chez
 * le fournisseur ; la boutique reste la référence pour l'état du serveur.
 */
interface Passerelle
{
    /** Code interne : « stripe » ou « paypal ». */
    public function code(): string;

    /** Libellé montré au client. */
    public function libelle(): string;

    /** Clés renseignées (nécessaire pour traiter les renouvellements). */
    public function estConfiguree(): bool;

    /** Proposée au moment de commander. */
    public function estActive(): bool;

    /** Crée la session de paiement et renvoie l'adresse où envoyer le client. */
    public function demarrer(Abonnement $abonnement): string;

    /** Retour du client après le paiement : vérifie l'état chez le fournisseur. */
    public function confirmer(Abonnement $abonnement, Request $request): void;

    /** Résilie chez le fournisseur : à la fin de la période payée, ou tout de suite. */
    public function resilier(Abonnement $abonnement, bool $immediat): void;

    /** Annule une résiliation programmée (si le fournisseur le permet). */
    public function reprendre(Abonnement $abonnement): void;

    /** Traite une notification envoyée par le fournisseur. */
    public function webhook(Request $request): void;

    /** Vérifie que les clés fonctionnent ; renvoie une description du compte. */
    public function tester(): string;
}
