<?php

namespace Pterodactyl\Boutique\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Pterodactyl\Boutique\Format;
use Pterodactyl\Boutique\Models\Offre;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Models\Egg;

class AccueilController extends Controller
{
    public function __construct(private Reglages $reglages)
    {
    }

    /** Page d'accueil publique (aussi affichée sur « / » pour les visiteurs). */
    public function index(): View
    {
        $offres = $this->reglages->bool('active') ? Offre::query()->visibles()->get() : collect();
        // Jusqu'à 3 offres, dans l'ordre d'affichage ; s'il y en a plus, celles mises en avant passent d'abord.
        $vedettes = $offres->count() <= 3
            ? $offres->values()
            : $offres->sortByDesc(fn (Offre $offre) => (int) $offre->mise_en_avant)->take(3)
                ->sortBy(fn (Offre $offre) => [$offre->ordre, $offre->prix])->values();

        $ids = $offres->flatMap(fn (Offre $offre) => $offre->eggs ?? [])->map(fn ($id) => (int) $id)->unique()->values()->all();
        $jeux = $ids === [] ? collect() : Egg::query()->whereIn('id', $ids)->orderBy('name')->pluck('name')->unique()->values();

        return view('boutique.accueil', [
            'vedettes' => $vedettes->take(4),
            'nombreOffres' => $offres->count(),
            'prixMin' => $offres->map(fn (Offre $offre) => Format::mensuel($offre->prix, $offre->periode, $offre->nombre_periodes))->min(),
            'jeux' => $jeux,
            'atouts' => $this->reglages->lignes('accueil:atouts'),
            'faq' => $this->reglages->lignes('accueil:faq'),
        ]);
    }

    /** État de la boutique, lu par le thème pour afficher ses liens. */
    public function statut(): JsonResponse
    {
        return response()->json([
            'boutique' => $this->reglages->bool('active'),
            'inscription' => $this->reglages->bool('inscription'),
            'accueil' => $this->reglages->bool('accueil'),
        ])->header('Cache-Control', 'public, max-age=60');
    }
}
