<?php

namespace Pterodactyl\Boutique\Paiements;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Models\EvenementWebhook;
use Pterodactyl\Boutique\Models\Paiement;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Boutique\Services\Abonnements;

/**
 * Paiement par carte avec Stripe Checkout, en mode abonnement.
 *
 * Évènements à activer sur le webhook (Stripe → Développeurs → Webhooks) :
 * checkout.session.completed, invoice.paid, invoice.payment_failed,
 * customer.subscription.updated, customer.subscription.deleted.
 */
class Stripe implements Passerelle
{
    private const API = 'https://api.stripe.com/v1';

    /** Version d'API figée : les réponses gardent la même forme, quelle que soit celle du compte. */
    private const VERSION = '2024-06-20';

    /** Écart toléré entre l'horloge de Stripe et la nôtre pour une signature de webhook. */
    private const TOLERANCE = 300;

    public const EVENEMENTS = [
        'checkout.session.completed',
        'invoice.paid',
        'invoice.payment_failed',
        'customer.subscription.updated',
        'customer.subscription.deleted',
    ];

    public function __construct(private Reglages $reglages, private Abonnements $abonnements)
    {
    }

    public function code(): string
    {
        return 'stripe';
    }

    public function libelle(): string
    {
        return 'Carte bancaire';
    }

    public function estConfiguree(): bool
    {
        return $this->reglages->get('stripe:secret') !== '';
    }

    public function estActive(): bool
    {
        return $this->reglages->bool('stripe:actif') && $this->estConfiguree();
    }

    public function demarrer(Abonnement $abonnement): string
    {
        $session = $this->appel('post', '/checkout/sessions', [
            'mode' => 'subscription',
            'locale' => 'fr',
            'customer_email' => $abonnement->user->email,
            'client_reference_id' => (string) $abonnement->id,
            // {CHECKOUT_SESSION_ID} est remplacé par Stripe : il doit rester tel quel dans l'adresse.
            'success_url' => route('boutique.retour', $abonnement->id) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('boutique.annule', $abonnement->id),
            'allow_promotion_codes' => 'true',
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => strtolower($abonnement->devise),
                    'unit_amount' => $abonnement->prix,
                    'product' => $this->produit($abonnement),
                    'recurring' => [
                        'interval' => $abonnement->periode,
                        'interval_count' => $abonnement->nombre_periodes,
                    ],
                ],
            ]],
            'metadata' => ['abonnement' => (string) $abonnement->id],
            'subscription_data' => ['metadata' => ['abonnement' => (string) $abonnement->id]],
        ]);

        if (!is_string($session['url'] ?? null) || !is_string($session['id'] ?? null)) {
            throw new PaiementException('Stripe n’a pas renvoyé de page de paiement.');
        }
        $abonnement->update(['reference_paiement' => $session['id']]);

        return $session['url'];
    }

    public function confirmer(Abonnement $abonnement, Request $request): void
    {
        $id = (string) $request->query('session_id', '');
        if ($id === '' && $abonnement->statut === Abonnement::EN_ATTENTE) {
            $id = (string) $abonnement->reference_paiement;
        }

        if (str_starts_with($id, 'cs_')) {
            $this->depuisSession($abonnement, $this->session($id));

            return;
        }

        // Abonnement déjà en place : relit son état chez Stripe (bouton « Relire l'état » de l'administration).
        if (is_string($abonnement->reference_fournisseur) && str_starts_with($abonnement->reference_fournisseur, 'sub_')) {
            $this->abonnementModifie($this->appel('get', '/subscriptions/' . rawurlencode($abonnement->reference_fournisseur)), false);
        }
    }

    public function resilier(Abonnement $abonnement, bool $immediat): void
    {
        $id = $this->reference($abonnement);
        if ($immediat) {
            $this->appel('delete', '/subscriptions/' . rawurlencode($id));

            return;
        }

        $this->appel('post', '/subscriptions/' . rawurlencode($id), ['cancel_at_period_end' => 'true']);
    }

    public function reprendre(Abonnement $abonnement): void
    {
        $this->appel('post', '/subscriptions/' . rawurlencode($this->reference($abonnement)), ['cancel_at_period_end' => 'false']);
    }

    public function webhook(Request $request): void
    {
        $corps = $request->getContent();
        $this->verifierSignature($corps, (string) $request->header('Stripe-Signature', ''));

        $evenement = json_decode($corps, true);
        if (!is_array($evenement) || !is_string($evenement['id'] ?? null) || !is_string($evenement['type'] ?? null)) {
            throw new SignatureInvalide('Notification Stripe illisible.');
        }
        if (EvenementWebhook::dejaTraite('stripe', $evenement['id'])) {
            return;
        }

        $objet = is_array($evenement['data']['object'] ?? null) ? $evenement['data']['object'] : [];
        match ($evenement['type']) {
            'checkout.session.completed' => $this->sessionTerminee($objet),
            'invoice.paid' => $this->facturePayee($objet),
            'invoice.payment_failed' => $this->factureEchouee($objet),
            'customer.subscription.updated' => $this->abonnementModifie($objet, false),
            'customer.subscription.deleted' => $this->abonnementModifie($objet, true),
            default => null,
        };

        EvenementWebhook::marquer('stripe', $evenement['id'], $evenement['type']);
    }

    public function tester(): string
    {
        $compte = $this->appel('get', '/account');
        $nom = $compte['settings']['dashboard']['display_name'] ?? $compte['business_profile']['name'] ?? $compte['email'] ?? $compte['id'] ?? 'compte Stripe';
        $mode = $this->mode() === 'live' ? 'mode réel' : 'mode test';

        return "$nom ($mode)";
    }

    // -------------------------------------------------------------------------
    //  Évènements
    // -------------------------------------------------------------------------

    private function sessionTerminee(array $session): void
    {
        if (($session['mode'] ?? '') !== 'subscription' || !is_string($session['id'] ?? null)) {
            return;
        }
        $abonnement = Abonnement::query()
            ->where('id', (int) ($session['client_reference_id'] ?? 0))
            ->where('fournisseur', 'stripe')
            ->first();
        if ($abonnement instanceof Abonnement) {
            $this->depuisSession($abonnement, $this->session($session['id']));
        }
    }

    private function facturePayee(array $facture): void
    {
        [$abonnement, $stripe] = $this->depuisFacture($facture);
        if (!$abonnement instanceof Abonnement) {
            return;
        }

        $premier = !$abonnement->paiements()->where('statut', Paiement::PAYE)->exists();
        $nouveau = is_string($facture['id'] ?? null) && $this->abonnements->enregistrerPaiement(
            $abonnement,
            'stripe',
            $facture['id'],
            (int) ($facture['amount_paid'] ?? 0),
            (string) ($facture['currency'] ?? $abonnement->devise),
            Paiement::PAYE
        );

        $this->abonnements->paiementConfirme(
            $abonnement,
            $stripe['id'],
            is_string($stripe['customer'] ?? null) ? $stripe['customer'] : null,
            $this->finFacture($facture) ?? $this->finPeriode($stripe),
            $nouveau && !$premier && ($facture['billing_reason'] ?? '') !== 'subscription_create'
        );
    }

    private function factureEchouee(array $facture): void
    {
        [$abonnement] = $this->depuisFacture($facture);
        if (!$abonnement instanceof Abonnement) {
            return;
        }

        if (is_string($facture['id'] ?? null)) {
            $this->abonnements->enregistrerPaiement(
                $abonnement,
                'stripe',
                $facture['id'],
                (int) ($facture['amount_due'] ?? $abonnement->prix),
                (string) ($facture['currency'] ?? $abonnement->devise),
                Paiement::ECHOUE
            );
        }
        $this->abonnements->paiementEchoue($abonnement, is_string($facture['hosted_invoice_url'] ?? null) ? $facture['hosted_invoice_url'] : null);
    }

    private function abonnementModifie(array $stripe, bool $supprime): void
    {
        $abonnement = $this->trouver($stripe);
        if (!$abonnement instanceof Abonnement) {
            return;
        }

        $statut = (string) ($stripe['status'] ?? '');
        $etat = match (true) {
            $supprime, $statut === 'canceled', (bool) ($stripe['cancel_at_period_end'] ?? false) => 'resilie',
            in_array($statut, ['past_due', 'unpaid'], true) => 'impaye',
            in_array($statut, ['active', 'trialing'], true) => 'actif',
            default => null,
        };

        // La date « payé jusqu'au » n'est pas reprise d'ici : Stripe avance la période dès qu'une
        // facture de renouvellement est émise, avant même qu'elle soit payée (voir facturePayee).
        $this->abonnements->synchroniser($abonnement, $etat, null);
    }

    // -------------------------------------------------------------------------
    //  Outils
    // -------------------------------------------------------------------------

    private function depuisSession(Abonnement $abonnement, array $session): void
    {
        if ((string) ($session['client_reference_id'] ?? '') !== (string) $abonnement->id) {
            throw new PaiementException('Cette session de paiement ne correspond pas à cet abonnement.');
        }
        if (($session['status'] ?? '') !== 'complete' || !in_array($session['payment_status'] ?? '', ['paid', 'no_payment_required'], true)) {
            return; // Paiement pas encore validé : le webhook prendra le relais.
        }

        $stripe = $session['subscription'] ?? null;
        if (is_string($stripe)) {
            $stripe = $this->appel('get', '/subscriptions/' . rawurlencode($stripe));
        }
        if (!is_array($stripe) || !is_string($stripe['id'] ?? null)) {
            throw new PaiementException('Abonnement Stripe introuvable pour cette session.');
        }

        if (is_string($session['invoice'] ?? null)) {
            $this->abonnements->enregistrerPaiement(
                $abonnement,
                'stripe',
                $session['invoice'],
                (int) ($session['amount_total'] ?? $abonnement->prix),
                (string) ($session['currency'] ?? $abonnement->devise),
                Paiement::PAYE
            );
        }

        $this->abonnements->paiementConfirme(
            $abonnement,
            $stripe['id'],
            is_string($session['customer'] ?? null) ? $session['customer'] : null,
            $this->finPeriode($stripe),
            false
        );
    }

    /**
     * @return array{0: Abonnement|null, 1: array<string, mixed>}
     */
    private function depuisFacture(array $facture): array
    {
        // Selon la version d'API du webhook, l'abonnement est à la racine ou dans « parent ».
        $id = $facture['subscription'] ?? ($facture['parent']['subscription_details']['subscription'] ?? null);
        if (is_array($id)) {
            $id = $id['id'] ?? null;
        }
        if (!is_string($id) || $id === '') {
            return [null, []];
        }

        $stripe = $this->appel('get', '/subscriptions/' . rawurlencode($id));

        return [$this->trouver($stripe), $stripe];
    }

    private function trouver(array $stripe): ?Abonnement
    {
        $id = $stripe['id'] ?? null;
        if (!is_string($id)) {
            return null;
        }

        $abonnement = Abonnement::query()->where('fournisseur', 'stripe')->where('reference_fournisseur', $id)->first();
        if ($abonnement instanceof Abonnement) {
            return $abonnement;
        }

        $notre = (int) ($stripe['metadata']['abonnement'] ?? 0);

        return $notre > 0
            ? Abonnement::query()->where('fournisseur', 'stripe')->where('id', $notre)->first()
            : null;
    }

    private function session(string $id): array
    {
        return $this->appel('get', '/checkout/sessions/' . rawurlencode($id), ['expand' => ['subscription']]);
    }

    private function finPeriode(array $stripe): ?Carbon
    {
        $fin = $stripe['current_period_end'] ?? ($stripe['items']['data'][0]['current_period_end'] ?? null);

        return is_numeric($fin) ? Carbon::createFromTimestamp((int) $fin, config('app.timezone', 'UTC')) : null;
    }

    /** Fin de la période couverte par une facture payée. */
    private function finFacture(array $facture): ?Carbon
    {
        $fin = null;
        foreach ($facture['lines']['data'] ?? [] as $ligne) {
            $valeur = $ligne['period']['end'] ?? null;
            if (is_numeric($valeur) && ($fin === null || (int) $valeur > $fin)) {
                $fin = (int) $valeur;
            }
        }

        // Dans le fuseau du panel : Laravel enregistre l'heure telle quelle, sans conversion.
        return $fin !== null ? Carbon::createFromTimestamp($fin, config('app.timezone', 'UTC')) : null;
    }

    private function reference(Abonnement $abonnement): string
    {
        if (!is_string($abonnement->reference_fournisseur) || $abonnement->reference_fournisseur === '') {
            throw new PaiementException('Cet abonnement n’a pas encore d’abonnement Stripe associé.');
        }

        return $abonnement->reference_fournisseur;
    }

    /** Produit Stripe de l'offre (créé à la première commande, distinct en mode test et en mode réel). */
    private function produit(Abonnement $abonnement): string
    {
        $offre = $abonnement->offre;
        $prefixe = $this->mode() . ':';

        if ($offre !== null && is_string($offre->stripe_produit) && str_starts_with($offre->stripe_produit, $prefixe)) {
            $id = substr($offre->stripe_produit, strlen($prefixe));
            try {
                // Garde le nom affiché sur la page de paiement à jour si l'offre a été renommée.
                $this->appel('post', '/products/' . rawurlencode($id), ['name' => $abonnement->offre_nom, 'active' => 'true']);

                return $id;
            } catch (PaiementException) {
                // Produit supprimé chez Stripe : on en recrée un.
            }
        }

        $produit = $this->appel('post', '/products', [
            'name' => $abonnement->offre_nom,
            'metadata' => ['offre' => (string) $abonnement->offre_id],
        ]);
        if (!is_string($produit['id'] ?? null)) {
            throw new PaiementException('Stripe n’a pas pu créer le produit de l’offre.');
        }
        $offre?->update(['stripe_produit' => $prefixe . $produit['id']]);

        return $produit['id'];
    }

    private function mode(): string
    {
        $cle = $this->reglages->get('stripe:secret');

        return str_starts_with($cle, 'sk_live_') || str_starts_with($cle, 'rk_live_') ? 'live' : 'test';
    }

    private function verifierSignature(string $corps, string $entete): void
    {
        $secret = $this->reglages->get('stripe:webhook');
        if ($secret === '') {
            throw new SignatureInvalide('Le secret de signature du webhook Stripe n’est pas renseigné.');
        }

        $horodatage = null;
        $signatures = [];
        foreach (explode(',', $entete) as $element) {
            [$cle, $valeur] = array_pad(explode('=', trim($element), 2), 2, '');
            if ($cle === 't') {
                $horodatage = $valeur;
            } elseif ($cle === 'v1') {
                $signatures[] = $valeur;
            }
        }

        if (!is_string($horodatage) || !ctype_digit($horodatage) || $signatures === []) {
            throw new SignatureInvalide('En-tête Stripe-Signature absent ou illisible.');
        }
        if (abs(time() - (int) $horodatage) > self::TOLERANCE) {
            throw new SignatureInvalide('Notification Stripe trop ancienne.');
        }

        $attendue = hash_hmac('sha256', $horodatage . '.' . $corps, $secret);
        foreach ($signatures as $signature) {
            if (hash_equals($attendue, $signature)) {
                return;
            }
        }

        throw new SignatureInvalide('Signature Stripe invalide (vérifie le secret du webhook).');
    }

    private function appel(string $methode, string $chemin, array $donnees = []): array
    {
        $secret = $this->reglages->get('stripe:secret');
        if ($secret === '') {
            throw new PaiementException('Stripe n’est pas configuré.');
        }

        $requete = Http::withToken($secret)
            ->withHeaders(['Stripe-Version' => self::VERSION])
            ->acceptJson()
            ->timeout(25)
            ->baseUrl(rtrim((string) (env('BOUTIQUE_STRIPE_API') ?: self::API), '/'));

        $reponse = match ($methode) {
            'get' => $requete->get(ltrim($chemin, '/'), $donnees),
            'delete' => $requete->asForm()->delete(ltrim($chemin, '/'), $donnees),
            default => $requete->asForm()->post(ltrim($chemin, '/'), $donnees),
        };

        if ($reponse->failed()) {
            $message = $reponse->json('error.message');

            throw new PaiementException('Stripe : ' . (is_string($message) && $message !== '' ? $message : 'erreur HTTP ' . $reponse->status()));
        }

        $json = $reponse->json();

        return is_array($json) ? $json : [];
    }
}
