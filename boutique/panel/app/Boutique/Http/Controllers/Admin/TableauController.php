<?php

namespace Pterodactyl\Boutique\Http\Controllers\Admin;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Pterodactyl\Boutique\Format;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Models\Offre;
use Pterodactyl\Boutique\Models\Paiement;
use Pterodactyl\Boutique\Paiements\Passerelles;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Http\Controllers\Controller;

class TableauController extends Controller
{
    public function __construct(private Reglages $reglages, private Passerelles $passerelles)
    {
    }

    public function index(): View
    {
        $devise = $this->reglages->devise();

        $recurrents = Abonnement::query()->whereIn('statut', [Abonnement::ACTIF, Abonnement::IMPAYE])->get(['prix', 'devise', 'periode', 'nombre_periodes']);
        $mensuel = $recurrents->where('devise', $devise)->sum(fn (Abonnement $a) => Format::mensuel($a->prix, $a->periode, $a->nombre_periodes));

        $payes = Paiement::query()->where('statut', Paiement::PAYE)->where('devise', $devise);
        $debutMois = now()->startOfMonth();

        $mois = [];
        for ($i = 5; $i >= 0; --$i) {
            $debut = now()->startOfMonth()->subMonthsNoOverflow($i);
            $mois[] = [
                'libelle' => ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'][$debut->month - 1],
                'montant' => (int) (clone $payes)->whereBetween('paye_le', [$debut, $debut->copy()->endOfMonth()])->sum('montant'),
            ];
        }

        $stripe = $this->passerelles->get('stripe');
        $paypal = $this->passerelles->get('paypal');
        $derniere = $this->reglages->get('derniere_verification');

        return view('boutique.admin.tableau', [
            'devise' => $devise,
            'stats' => [
                'actifs' => Abonnement::query()->whereIn('statut', [Abonnement::ACTIF, Abonnement::IMPAYE, Abonnement::RESILIE])->count(),
                'mensuel' => (int) $mensuel,
                'mois' => (int) (clone $payes)->where('paye_le', '>=', $debutMois)->sum('montant'),
                'total' => (int) (clone $payes)->sum('montant'),
                'clients' => Abonnement::query()->whereIn('statut', Abonnement::STATUTS_EN_COURS)->distinct()->count('user_id'),
                'impayes' => Abonnement::query()->where('statut', Abonnement::IMPAYE)->count(),
            ],
            'graphique' => $mois,
            'aCreer' => Abonnement::query()->with('user')->whereIn('statut', [Abonnement::ACTIF, Abonnement::IMPAYE, Abonnement::RESILIE])->whereNull('server_id')->whereNotNull('erreur_creation')->latest('id')->get(),
            'derniersAbonnements' => Abonnement::query()->with('user')->where('statut', '!=', Abonnement::EN_ATTENTE)->latest('id')->limit(8)->get(),
            'derniersPaiements' => Paiement::query()->with('abonnement.user')->latest('id')->limit(8)->get(),
            // Les lignes « webhook » n'apparaissent que pour un moyen de paiement activé.
            'verifications' => array_values(array_filter([
                ['Au moins une offre active', Offre::query()->where('active', true)->exists(), route('admin.boutique.offres.create'), 'Créer une offre'],
                ['Un moyen de paiement activé', $stripe->estActive() || $paypal->estActive(), route('admin.boutique.reglages'), 'Configurer Stripe ou PayPal'],
                $stripe->estActive() ? ['Webhook Stripe configuré', $this->reglages->get('stripe:webhook') !== '', route('admin.boutique.reglages') . '#stripe', 'Renseigner le secret du webhook'] : null,
                $paypal->estActive() ? ['Webhook PayPal configuré', $this->reglages->get('paypal:webhook_id') !== '', route('admin.boutique.reglages') . '#paypal', 'Renseigner l’identifiant du webhook'] : null,
                ['Tâche planifiée (cron) active', $derniere !== '' && Carbon::createFromTimestamp((int) $derniere)->gt(now()->subMinutes(30)), null, 'Ajoute le cron « schedule:run » (voir le README)'],
            ])),
            'derniereVerification' => $derniere !== '' ? Carbon::createFromTimestamp((int) $derniere) : null,
        ]);
    }
}
