<?php

namespace Pterodactyl\Boutique\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Pterodactyl\Boutique\Format;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Paiements\PaiementException;
use Pterodactyl\Boutique\Paiements\Passerelles;
use Pterodactyl\Boutique\Services\Abonnements;
use Pterodactyl\Http\Controllers\Controller;

/**
 * « Mes abonnements » : suivi, historique des paiements et résiliation.
 */
class EspaceClientController extends Controller
{
    public function __construct(private Passerelles $passerelles, private Abonnements $abonnements)
    {
    }

    public function index(Request $request): View
    {
        $abonnements = Abonnement::query()
            ->where('user_id', $request->user()->id)
            ->where('statut', '!=', Abonnement::EN_ATTENTE)
            ->with(['server', 'egg', 'paiements'])
            ->orderByRaw('CASE WHEN statut = ? THEN 1 ELSE 0 END', [Abonnement::TERMINE])
            ->latest('id')
            ->get();

        return view('boutique.abonnements', ['abonnements' => $abonnements]);
    }

    public function resilier(Request $request, Abonnement $abonnement): RedirectResponse
    {
        abort_unless($abonnement->user_id === $request->user()->id, 404);
        if (!$abonnement->resiliable()) {
            return back()->with('boutique:erreur', 'Cet abonnement ne peut pas être résilié.');
        }

        try {
            $this->abonnements->resilier($abonnement, $this->passerelles->get($abonnement->fournisseur), false);
        } catch (PaiementException $exception) {
            report($exception);

            return back()->with('boutique:erreur', 'La résiliation n’a pas pu être enregistrée chez ' . $abonnement->nomFournisseur() . '. Réessaie dans un instant.');
        }

        $abonnement->refresh();
        $fin = $abonnement->fin_periode !== null && $abonnement->fin_periode->isFuture()
            ? ' Ton serveur reste disponible jusqu’au ' . Format::date($abonnement->fin_periode) . '.'
            : '';

        return back()->with('boutique:succes', 'Abonnement résilié : plus aucun prélèvement ne sera effectué.' . $fin);
    }

    public function reprendre(Request $request, Abonnement $abonnement): RedirectResponse
    {
        abort_unless($abonnement->user_id === $request->user()->id, 404);
        if (!$abonnement->reprenable()) {
            return back()->with('boutique:erreur', 'Cet abonnement ne peut pas être repris : commande à nouveau depuis la boutique.');
        }

        try {
            $this->abonnements->reprendre($abonnement, $this->passerelles->get($abonnement->fournisseur));
        } catch (PaiementException $exception) {
            report($exception);

            return back()->with('boutique:erreur', 'L’abonnement n’a pas pu être repris. Réessaie dans un instant.');
        }

        return back()->with('boutique:succes', 'Ton abonnement continue : le prochain renouvellement aura lieu normalement.');
    }
}
