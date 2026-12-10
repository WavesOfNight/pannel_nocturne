<?php

namespace Pterodactyl\Boutique\Paiements;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Models\EvenementWebhook;
use Pterodactyl\Boutique\Models\Paiement;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Boutique\Services\Abonnements;

/**
 * Paiement avec PayPal (API Subscriptions v1).
 *
 * Évènements à cocher sur le webhook (developer.paypal.com → Apps & Credentials → ton app → Webhooks) :
 * BILLING.SUBSCRIPTION.ACTIVATED, BILLING.SUBSCRIPTION.CANCELLED, BILLING.SUBSCRIPTION.SUSPENDED,
 * BILLING.SUBSCRIPTION.EXPIRED, BILLING.SUBSCRIPTION.PAYMENT.FAILED, PAYMENT.SALE.COMPLETED.
 */
class PayPal implements Passerelle
{
    private const API = ['sandbox' => 'https://api-m.sandbox.paypal.com', 'live' => 'https://api-m.paypal.com'];

    public const EVENEMENTS = [
        'BILLING.SUBSCRIPTION.ACTIVATED',
        'BILLING.SUBSCRIPTION.CANCELLED',
        'BILLING.SUBSCRIPTION.SUSPENDED',
        'BILLING.SUBSCRIPTION.EXPIRED',
        'BILLING.SUBSCRIPTION.PAYMENT.FAILED',
        'PAYMENT.SALE.COMPLETED',
    ];

    private const UNITES = ['month' => 'MONTH', 'year' => 'YEAR'];

    public function __construct(private Reglages $reglages, private Abonnements $abonnements)
    {
    }

    public function code(): string
    {
        return 'paypal';
    }

    public function libelle(): string
    {
        return 'PayPal';
    }

    public function estConfiguree(): bool
    {
        return $this->reglages->get('paypal:client_id') !== '' && $this->reglages->get('paypal:secret') !== '';
    }

    public function estActive(): bool
    {
        return $this->reglages->bool('paypal:actif') && $this->estConfiguree();
    }

    public function demarrer(Abonnement $abonnement): string
    {
        $user = $abonnement->user;
        $reponse = $this->appel('post', '/v1/billing/subscriptions', [
            'plan_id' => $this->plan($abonnement),
            'custom_id' => (string) $abonnement->id,
            'subscriber' => [
                'email_address' => $user->email,
                'name' => ['given_name' => mb_substr($user->name_first, 0, 140), 'surname' => mb_substr($user->name_last, 0, 140)],
            ],
            'application_context' => [
                'brand_name' => mb_substr($this->reglages->marque(), 0, 127),
                'locale' => 'fr-FR',
                'shipping_preference' => 'NO_SHIPPING',
                'user_action' => 'SUBSCRIBE_NOW',
                'return_url' => route('boutique.retour', $abonnement->id),
                'cancel_url' => route('boutique.annule', $abonnement->id),
            ],
        ], ['PayPal-Request-Id' => 'boutique-' . $abonnement->id . '-' . substr(sha1((string) microtime(true)), 0, 10)]);

        $lien = collect($reponse['links'] ?? [])->firstWhere('rel', 'approve')['href'] ?? null;
        if (!is_string($reponse['id'] ?? null) || !is_string($lien)) {
            throw new PaiementException('PayPal n’a pas renvoyé de page de paiement.');
        }
        $abonnement->update(['reference_paiement' => $reponse['id'], 'reference_fournisseur' => $reponse['id']]);

        return $lien;
    }

    public function confirmer(Abonnement $abonnement, Request $request): void
    {
        $id = (string) $abonnement->reference_fournisseur;
        $retour = (string) $request->query('subscription_id', '');
        if ($retour !== '' && $retour !== $id) {
            throw new PaiementException('Ce retour PayPal ne correspond pas à cet abonnement.');
        }
        if ($id === '') {
            return;
        }

        $this->depuisAbonnement($abonnement, $this->abonnementPayPal($id), false);
    }

    public function resilier(Abonnement $abonnement, bool $immediat): void
    {
        // Chez PayPal, la résiliation est toujours immédiate : plus aucun prélèvement. Le serveur
        // reste malgré tout actif jusqu'à la fin de la période déjà payée (géré par la boutique).
        $id = $this->reference($abonnement);
        $etat = $this->abonnementPayPal($id)['status'] ?? '';
        if (in_array($etat, ['CANCELLED', 'EXPIRED'], true)) {
            return;
        }

        $this->appel('post', '/v1/billing/subscriptions/' . rawurlencode($id) . '/cancel', [
            'reason' => $immediat ? 'Résiliation immédiate' : 'Résiliation demandée par le client',
        ]);
    }

    public function reprendre(Abonnement $abonnement): void
    {
        throw new PaiementException('Un abonnement PayPal résilié ne peut pas être repris : il faut commander à nouveau.');
    }

    public function webhook(Request $request): void
    {
        $corps = $request->getContent();
        $evenement = json_decode($corps, true);
        if (!is_array($evenement) || !is_string($evenement['id'] ?? null) || !is_string($evenement['event_type'] ?? null)) {
            throw new SignatureInvalide('Notification PayPal illisible.');
        }
        $this->verifierSignature($request, $corps);

        if (EvenementWebhook::dejaTraite('paypal', $evenement['id'])) {
            return;
        }

        $ressource = is_array($evenement['resource'] ?? null) ? $evenement['resource'] : [];
        switch ($evenement['event_type']) {
            case 'BILLING.SUBSCRIPTION.ACTIVATED':
            case 'BILLING.SUBSCRIPTION.RE-ACTIVATED':
            case 'BILLING.SUBSCRIPTION.UPDATED':
            case 'BILLING.SUBSCRIPTION.CANCELLED':
            case 'BILLING.SUBSCRIPTION.SUSPENDED':
            case 'BILLING.SUBSCRIPTION.EXPIRED':
                $this->surAbonnement($ressource);
                break;
            case 'BILLING.SUBSCRIPTION.PAYMENT.FAILED':
                $this->surEchec($ressource);
                break;
            case 'PAYMENT.SALE.COMPLETED':
                $this->surPaiement($ressource);
                break;
        }

        EvenementWebhook::marquer('paypal', $evenement['id'], $evenement['event_type']);
    }

    public function tester(): string
    {
        $this->jeton(true);
        return 'Identifiants valides (' . ($this->mode() === 'live' ? 'mode réel' : 'bac à sable') . ')';
    }

    // -------------------------------------------------------------------------
    //  Évènements
    // -------------------------------------------------------------------------

    private function surAbonnement(array $ressource): void
    {
        $id = $ressource['id'] ?? null;
        $abonnement = is_string($id) ? $this->trouver($id, $ressource['custom_id'] ?? null) : null;
        if ($abonnement instanceof Abonnement) {
            // Toujours relire l'état chez PayPal plutôt que se fier au contenu de la notification.
            $this->depuisAbonnement($abonnement, $this->abonnementPayPal($id), true);
        }
    }

    private function surEchec(array $ressource): void
    {
        $id = $ressource['id'] ?? null;
        $abonnement = is_string($id) ? $this->trouver($id, $ressource['custom_id'] ?? null) : null;
        if ($abonnement instanceof Abonnement) {
            $this->abonnements->paiementEchoue($abonnement, null);
        }
    }

    private function surPaiement(array $vente): void
    {
        $id = $vente['billing_agreement_id'] ?? null;
        $abonnement = is_string($id) ? $this->trouver($id, $vente['custom'] ?? null) : null;
        if (!$abonnement instanceof Abonnement || !is_string($vente['id'] ?? null)) {
            return;
        }

        $premier = !$abonnement->paiements()->where('statut', Paiement::PAYE)->exists();
        $nouveau = $this->abonnements->enregistrerPaiement(
            $abonnement,
            'paypal',
            $vente['id'],
            $this->centimes($vente['amount']['total'] ?? null, $abonnement->prix),
            (string) ($vente['amount']['currency'] ?? $abonnement->devise),
            Paiement::PAYE
        );

        $paypal = $this->abonnementPayPal($id);
        $this->abonnements->paiementConfirme($abonnement, $id, $this->payeur($paypal), $this->finPeriode($paypal), $nouveau && !$premier);
    }

    // -------------------------------------------------------------------------
    //  Outils
    // -------------------------------------------------------------------------

    private function depuisAbonnement(Abonnement $abonnement, array $paypal, bool $notification): void
    {
        if ((string) ($paypal['custom_id'] ?? '') !== (string) $abonnement->id) {
            throw new PaiementException('Cet abonnement PayPal ne correspond pas à cette commande.');
        }

        $id = (string) $paypal['id'];
        switch ($paypal['status'] ?? '') {
            case 'ACTIVE':
                $this->synchroniserPaiements($abonnement, $id);
                if ($abonnement->statut === Abonnement::EN_ATTENTE || $abonnement->statut === Abonnement::EXPIRE || $abonnement->server_id === null) {
                    $this->abonnements->paiementConfirme($abonnement, $id, $this->payeur($paypal), $this->finPeriode($paypal), false);
                } else {
                    // La date « payé jusqu'au » n'avance qu'à réception d'un paiement (PAYMENT.SALE.COMPLETED).
                    $this->abonnements->synchroniser($abonnement, Abonnement::ACTIF, null);
                }
                break;
            case 'SUSPENDED':
                if ($abonnement->statut !== Abonnement::EN_ATTENTE) {
                    $this->abonnements->synchroniser($abonnement, Abonnement::IMPAYE, null);
                }
                break;
            case 'CANCELLED':
            case 'EXPIRED':
                if ($abonnement->statut !== Abonnement::EN_ATTENTE) {
                    $this->abonnements->synchroniser($abonnement, Abonnement::RESILIE, null);
                }
                break;
            default:
                // APPROVAL_PENDING / APPROVED : le premier paiement n'est pas encore passé.
                break;
        }
    }

    /** Enregistre les paiements récents de l'abonnement (utile si les webhooks ne sont pas encore en place). */
    private function synchroniserPaiements(Abonnement $abonnement, string $id): void
    {
        try {
            $liste = $this->appel('get', '/v1/billing/subscriptions/' . rawurlencode($id) . '/transactions', [
                'start_time' => now()->subDays(45)->utc()->format('Y-m-d\TH:i:s.v\Z'),
                'end_time' => now()->addDay()->utc()->format('Y-m-d\TH:i:s.v\Z'),
            ]);
        } catch (PaiementException) {
            return;
        }

        foreach ($liste['transactions'] ?? [] as $transaction) {
            if (($transaction['status'] ?? '') !== 'COMPLETED' || !is_string($transaction['id'] ?? null)) {
                continue;
            }
            $brut = $transaction['amount_with_breakdown']['gross_amount'] ?? [];
            $this->abonnements->enregistrerPaiement(
                $abonnement,
                'paypal',
                $transaction['id'],
                $this->centimes($brut['value'] ?? null, $abonnement->prix),
                (string) ($brut['currency_code'] ?? $abonnement->devise),
                Paiement::PAYE,
                isset($transaction['time']) ? Carbon::parse($transaction['time'])->setTimezone(config('app.timezone', 'UTC')) : null
            );
        }
    }

    private function trouver(string $id, mixed $notre): ?Abonnement
    {
        $abonnement = Abonnement::query()->where('fournisseur', 'paypal')->where('reference_fournisseur', $id)->first();
        if ($abonnement === null && is_numeric($notre)) {
            $abonnement = Abonnement::query()->where('fournisseur', 'paypal')->where('id', (int) $notre)->first();
        }

        return $abonnement;
    }

    private function abonnementPayPal(string $id): array
    {
        $paypal = $this->appel('get', '/v1/billing/subscriptions/' . rawurlencode($id));
        if (!is_string($paypal['id'] ?? null)) {
            throw new PaiementException('Abonnement PayPal introuvable.');
        }

        return $paypal;
    }

    private function finPeriode(array $paypal): ?Carbon
    {
        $prochain = $paypal['billing_info']['next_billing_time'] ?? null;

        // PayPal donne l'heure en UTC ; Laravel l'enregistrerait telle quelle, sans conversion.
        return is_string($prochain) && $prochain !== '' ? Carbon::parse($prochain)->setTimezone(config('app.timezone', 'UTC')) : null;
    }

    private function payeur(array $paypal): ?string
    {
        $payeur = $paypal['subscriber']['payer_id'] ?? null;

        return is_string($payeur) ? $payeur : null;
    }

    private function centimes(mixed $valeur, int $defaut): int
    {
        return is_numeric($valeur) ? (int) round(((float) $valeur) * 100) : $defaut;
    }

    private function reference(Abonnement $abonnement): string
    {
        if (!is_string($abonnement->reference_fournisseur) || $abonnement->reference_fournisseur === '') {
            throw new PaiementException('Cet abonnement n’a pas d’abonnement PayPal associé.');
        }

        return $abonnement->reference_fournisseur;
    }

    /**
     * Plan PayPal de l'offre. PayPal ne permet pas de changer le prix d'un plan existant sans
     * risque : un nouveau plan est créé dès que le prix, la période ou la devise changent.
     */
    private function plan(Abonnement $abonnement): string
    {
        $offre = $abonnement->offre;
        $signature = sha1(implode('|', [$this->mode(), $abonnement->prix, $abonnement->devise, $abonnement->periode, $abonnement->nombre_periodes, $abonnement->offre_nom]));

        if ($offre !== null && $offre->paypal_signature === $signature && is_string($offre->paypal_plan) && $offre->paypal_plan !== '') {
            return $offre->paypal_plan;
        }

        $prefixe = $this->mode() . ':';
        $produit = $offre !== null && is_string($offre->paypal_produit) && str_starts_with($offre->paypal_produit, $prefixe)
            ? substr($offre->paypal_produit, strlen($prefixe))
            : null;

        if ($produit === null) {
            $reponse = $this->appel('post', '/v1/catalogs/products', [
                'name' => mb_substr($abonnement->offre_nom, 0, 127),
                'type' => 'SERVICE',
                'category' => 'SOFTWARE',
            ]);
            $produit = $reponse['id'] ?? null;
            if (!is_string($produit)) {
                throw new PaiementException('PayPal n’a pas pu créer le produit de l’offre.');
            }
            $offre?->update(['paypal_produit' => $prefixe . $produit]);
        }

        $reponse = $this->appel('post', '/v1/billing/plans', [
            'product_id' => $produit,
            'name' => mb_substr($abonnement->offre_nom . ' — ' . $abonnement->periodeTexte(), 0, 127),
            'status' => 'ACTIVE',
            'billing_cycles' => [[
                'frequency' => ['interval_unit' => self::UNITES[$abonnement->periode] ?? 'MONTH', 'interval_count' => $abonnement->nombre_periodes],
                'tenure_type' => 'REGULAR',
                'sequence' => 1,
                'total_cycles' => 0,
                'pricing_scheme' => ['fixed_price' => [
                    'value' => number_format($abonnement->prix / 100, 2, '.', ''),
                    'currency_code' => strtoupper($abonnement->devise),
                ]],
            ]],
            'payment_preferences' => [
                'auto_bill_outstanding' => true,
                'setup_fee_failure_action' => 'CANCEL',
                'payment_failure_threshold' => 2,
            ],
        ]);

        $plan = $reponse['id'] ?? null;
        if (!is_string($plan)) {
            throw new PaiementException('PayPal n’a pas pu créer le plan de l’offre.');
        }
        $offre?->update(['paypal_plan' => $plan, 'paypal_signature' => $signature]);

        return $plan;
    }

    private function verifierSignature(Request $request, string $corps): void
    {
        $webhook = $this->reglages->get('paypal:webhook_id');
        if ($webhook === '') {
            throw new SignatureInvalide('L’identifiant du webhook PayPal n’est pas renseigné.');
        }

        $entetes = [];
        foreach (['auth_algo' => 'PAYPAL-AUTH-ALGO', 'cert_url' => 'PAYPAL-CERT-URL', 'transmission_id' => 'PAYPAL-TRANSMISSION-ID', 'transmission_sig' => 'PAYPAL-TRANSMISSION-SIG', 'transmission_time' => 'PAYPAL-TRANSMISSION-TIME'] as $cle => $entete) {
            $valeur = (string) $request->header($entete, '');
            if ($valeur === '') {
                throw new SignatureInvalide("En-tête $entete absent.");
            }
            $entetes[$cle] = $valeur;
        }
        $entetes['webhook_id'] = $webhook;

        // La notification doit être renvoyée octet pour octet : on l'insère telle quelle dans le JSON.
        $json = rtrim(json_encode($entetes, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), '}') . ',"webhook_event":' . $corps . '}';
        $reponse = $this->requete()->withBody($json, 'application/json')->post('v1/notifications/verify-webhook-signature');

        if ($reponse->failed()) {
            throw new PaiementException('PayPal : vérification de la signature impossible (HTTP ' . $reponse->status() . ').');
        }
        if ($reponse->json('verification_status') !== 'SUCCESS') {
            throw new SignatureInvalide('Signature PayPal invalide (vérifie l’identifiant du webhook).');
        }
    }

    private function mode(): string
    {
        return $this->reglages->get('paypal:mode') === 'live' ? 'live' : 'sandbox';
    }

    private function base(): string
    {
        return rtrim((string) (env('BOUTIQUE_PAYPAL_API') ?: self::API[$this->mode()]), '/');
    }

    private function jeton(bool $forcer = false): string
    {
        $clientId = $this->reglages->get('paypal:client_id');
        $secret = $this->reglages->get('paypal:secret');
        if ($clientId === '' || $secret === '') {
            throw new PaiementException('PayPal n’est pas configuré.');
        }

        $cle = 'boutique:paypal:jeton:' . sha1($this->mode() . $clientId . $secret);
        if (!$forcer && is_string($jeton = Cache::get($cle))) {
            return $jeton;
        }

        $reponse = Http::withBasicAuth($clientId, $secret)
            ->asForm()
            ->acceptJson()
            ->timeout(25)
            ->post($this->base() . '/v1/oauth2/token', ['grant_type' => 'client_credentials']);

        $jeton = $reponse->json('access_token');
        if ($reponse->failed() || !is_string($jeton)) {
            $message = $reponse->json('error_description');

            throw new PaiementException('PayPal : ' . (is_string($message) ? $message : 'identifiants refusés (HTTP ' . $reponse->status() . ')'));
        }

        Cache::put($cle, $jeton, max(60, (int) $reponse->json('expires_in', 3600) - 300));

        return $jeton;
    }

    private function requete(): \Illuminate\Http\Client\PendingRequest
    {
        return Http::withToken($this->jeton())->acceptJson()->timeout(25)->baseUrl($this->base());
    }

    private function appel(string $methode, string $chemin, array $donnees = [], array $entetes = []): array
    {
        $requete = $this->requete()->withHeaders($entetes);
        $reponse = $methode === 'get'
            ? $requete->get(ltrim($chemin, '/'), $donnees)
            : $requete->asJson()->post(ltrim($chemin, '/'), $donnees);

        if ($reponse->status() === 401) {
            // Jeton expiré plus tôt que prévu : on en redemande un, une seule fois.
            $this->jeton(true);
            $requete = $this->requete()->withHeaders($entetes);
            $reponse = $methode === 'get' ? $requete->get(ltrim($chemin, '/'), $donnees) : $requete->asJson()->post(ltrim($chemin, '/'), $donnees);
        }

        if ($reponse->failed()) {
            $details = $reponse->json('details.0.description') ?? $reponse->json('message');

            throw new PaiementException('PayPal : ' . (is_string($details) && $details !== '' ? $details : 'erreur HTTP ' . $reponse->status()));
        }

        $json = $reponse->json();

        return is_array($json) ? $json : [];
    }
}
