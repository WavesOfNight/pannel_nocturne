<?php

namespace Pterodactyl\Boutique\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Boutique\Paiements\Passerelles;
use Pterodactyl\Boutique\Paiements\PayPal;
use Pterodactyl\Boutique\Paiements\Stripe;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Http\Controllers\Controller;

/**
 * Réglages de la boutique : général, page d'accueil, clés d'API Stripe et PayPal.
 */
class ReglagesController extends Controller
{
    private const TEXTES = [
        'marque:nom', 'marque:url', 'contact', 'discord', 'cgv',
        'accueil:badge', 'accueil:titre', 'accueil:sous_titre', 'accueil:annonce', 'accueil:atouts', 'accueil:faq',
        'paypal:client_id', 'paypal:webhook_id',
    ];

    private const CASES = ['active', 'inscription', 'accueil', 'stripe:actif', 'paypal:actif'];

    public function __construct(private AlertsMessageBag $alert, private Reglages $reglages, private Passerelles $passerelles)
    {
    }

    public function index(): View
    {
        return view('boutique.admin.reglages', [
            'r' => $this->reglages,
            'devises' => Reglages::DEVISES,
            'webhookStripe' => route('boutique.webhook.stripe'),
            'webhookPaypal' => route('boutique.webhook.paypal'),
            'evenementsStripe' => Stripe::EVENEMENTS,
            'evenementsPaypal' => PayPal::EVENEMENTS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'devise' => ['required', Rule::in(array_keys(Reglages::DEVISES))],
            'marque:nom' => ['nullable', 'string', 'max:60'],
            'marque:url' => ['nullable', 'url', 'max:191'],
            'contact' => ['nullable', 'string', 'max:191'],
            'discord' => ['nullable', 'url', 'max:191'],
            'cgv' => ['nullable', 'url', 'max:191'],
            'delai_suspension' => ['required', 'integer', 'between:0,720'],
            'delai_suppression' => ['required', 'integer', 'between:0,365'],
            'accueil:badge' => ['nullable', 'string', 'max:80'],
            'accueil:titre' => ['nullable', 'string', 'max:160'],
            'accueil:sous_titre' => ['nullable', 'string', 'max:400'],
            'accueil:annonce' => ['nullable', 'string', 'max:300'],
            'accueil:atouts' => ['nullable', 'string', 'max:4000'],
            'accueil:faq' => ['nullable', 'string', 'max:8000'],
            'stripe:secret' => ['nullable', 'string', 'max:255', 'regex:/^(sk|rk)_(test|live)_[A-Za-z0-9]+$/'],
            'stripe:webhook' => ['nullable', 'string', 'max:255', 'regex:/^whsec_[A-Za-z0-9]+$/'],
            'paypal:mode' => ['required', Rule::in(['sandbox', 'live'])],
            'paypal:client_id' => ['nullable', 'string', 'max:255'],
            'paypal:secret' => ['nullable', 'string', 'max:255'],
            'paypal:webhook_id' => ['nullable', 'string', 'max:64'],
        ], [
            'stripe:secret.regex' => 'La clé secrète Stripe commence par « sk_test_ », « sk_live_ » (ou « rk_… » pour une clé restreinte).',
            'stripe:webhook.regex' => 'Le secret du webhook Stripe commence par « whsec_ ».',
        ], [
            'marque:url' => 'adresse du site', 'discord' => 'lien Discord', 'cgv' => 'lien des CGV',
            'delai_suspension' => 'délai avant suspension', 'delai_suppression' => 'délai avant suppression',
        ]);

        foreach (self::TEXTES as $cle) {
            $this->reglages->set($cle, $request->input($cle));
        }
        foreach (self::CASES as $cle) {
            $this->reglages->set($cle, $request->boolean($cle) ? '1' : '0');
        }
        $this->reglages->set('devise', $request->input('devise'));
        $this->reglages->set('delai_suspension', (string) (int) $request->input('delai_suspension'));
        $this->reglages->set('delai_suppression', (string) (int) $request->input('delai_suppression'));
        $this->reglages->set('paypal:mode', $request->input('paypal:mode'));

        // Secrets : champ vide = valeur conservée ; case « effacer » pour la supprimer.
        foreach (Reglages::SECRETS as $cle) {
            if ($request->boolean('effacer:' . $cle)) {
                $this->reglages->set($cle, null);
            } elseif ($request->filled($cle)) {
                $this->reglages->set($cle, $request->input($cle));
            }
        }

        $avertissements = [];
        if ($this->reglages->bool('stripe:actif') && !$this->passerelles->get('stripe')->estConfiguree()) {
            $avertissements[] = 'Stripe est activé mais sa clé secrète est vide : il n’est pas proposé aux clients.';
        }
        if ($this->reglages->bool('paypal:actif') && !$this->passerelles->get('paypal')->estConfiguree()) {
            $avertissements[] = 'PayPal est activé mais son Client ID ou son secret est vide : il n’est pas proposé aux clients.';
        }

        $this->alert->success('Réglages de la boutique enregistrés.')->flash();
        foreach ($avertissements as $avertissement) {
            $this->alert->warning($avertissement)->flash();
        }

        return redirect()->route('admin.boutique.reglages');
    }

    /** Vérifie les clés enregistrées en interrogeant le fournisseur. */
    public function tester(string $fournisseur): RedirectResponse
    {
        try {
            $resultat = $this->passerelles->get($fournisseur)->tester();
            $this->alert->success(($fournisseur === 'paypal' ? 'PayPal' : 'Stripe') . ' : connexion réussie — ' . e($resultat))->flash();
        } catch (\Throwable $exception) {
            $this->alert->danger('Échec du test : ' . e($exception->getMessage()))->flash();
        }

        return redirect()->to(route('admin.boutique.reglages') . '#' . $fournisseur);
    }
}
