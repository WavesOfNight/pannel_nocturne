<?php

namespace Pterodactyl\Boutique\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Boutique\Format;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Models\Offre;
use Pterodactyl\Boutique\Services\CreationServeur;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Location;
use Pterodactyl\Models\Nest;

class OffresController extends Controller
{
    public function __construct(private AlertsMessageBag $alert, private CreationServeur $creation)
    {
    }

    public function index(): View
    {
        $offres = Offre::query()
            ->withCount(['abonnements as en_cours' => fn ($requete) => $requete->whereIn('statut', Abonnement::STATUTS_EN_COURS)])
            ->orderBy('ordre')
            ->orderBy('prix')
            ->get();

        return view('boutique.admin.offres.index', ['offres' => $offres]);
    }

    public function create(Request $request): View
    {
        $offre = new Offre([
            'periode' => 'month', 'nombre_periodes' => 1, 'memoire' => 4096, 'swap' => 0, 'disque' => 20480,
            'io' => 500, 'cpu' => 200, 'bases_de_donnees' => 1, 'sauvegardes' => 2, 'ports' => 1,
            'eggs' => [], 'active' => true, 'mise_en_avant' => false, 'ordre' => Offre::query()->max('ordre') + 1,
        ]);

        if ($request->filled('copie') && ($modele = Offre::query()->find((int) $request->query('copie'))) !== null) {
            $offre = $modele->replicate(['slug', 'stripe_produit', 'paypal_produit', 'paypal_plan', 'paypal_signature']);
            $offre->nom = $modele->nom . ' (copie)';
            $offre->active = false; // masquée tant que l'administrateur ne l'a pas relue
            $offre->ordre = Offre::query()->max('ordre') + 1;
        }

        return $this->formulaire($offre);
    }

    public function store(Request $request): RedirectResponse
    {
        $offre = new Offre($this->valider($request, null));
        $offre->save();

        $this->alert->success('Offre « ' . e($offre->nom) . ' » créée.')->flash();
        $this->avertirJeux($offre);

        return redirect()->route('admin.boutique.offres.edit', $offre->id);
    }

    public function edit(Offre $offre): View
    {
        return $this->formulaire($offre);
    }

    public function update(Request $request, Offre $offre): RedirectResponse
    {
        $offre->update($this->valider($request, $offre));

        $this->alert->success('Offre « ' . e($offre->nom) . ' » enregistrée. Les abonnements en cours gardent leur prix ; le nouveau prix s’applique aux nouvelles commandes.')->flash();
        $this->avertirJeux($offre);

        return redirect()->route('admin.boutique.offres.edit', $offre->id);
    }

    public function destroy(Offre $offre): RedirectResponse
    {
        if ($offre->abonnementsEnCours() > 0) {
            $offre->update(['active' => false]);
            $this->alert->warning('Cette offre a encore des abonnements en cours : elle a été masquée de la boutique au lieu d’être supprimée.')->flash();

            return redirect()->route('admin.boutique.offres');
        }

        $offre->delete();
        $this->alert->success('Offre supprimée.')->flash();

        return redirect()->route('admin.boutique.offres');
    }

    private function formulaire(Offre $offre): View
    {
        $nests = Nest::query()->with(['eggs' => fn ($requete) => $requete->orderBy('name')])->orderBy('name')->get();

        return view('boutique.admin.offres.formulaire', [
            'offre' => $offre,
            'nests' => $nests,
            'emplacements' => Location::query()->withCount('nodes')->orderBy('short')->get(),
            'periodes' => Format::PERIODES,
            'periodeActuelle' => Format::codePeriode($offre->periode ?? 'month', $offre->nombre_periodes ?? 1),
        ]);
    }

    private function valider(Request $request, ?Offre $offre): array
    {
        $request->merge([
            'slug' => Str::slug((string) ($request->input('slug') ?: $request->input('nom'))),
            'prix' => str_replace([',', ' ', "\u{00A0}"], ['.', '', ''], (string) $request->input('prix')),
        ]);

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:191'],
            'slug' => ['required', 'string', 'max:191', 'alpha_dash', Rule::unique('boutique_offres', 'slug')->ignore($offre?->id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'atouts' => ['nullable', 'string', 'max:2000'],
            'prix' => ['required', 'numeric', 'min:0.5', 'max:100000'],
            'periode' => ['required', Rule::in(array_keys(Format::PERIODES))],
            'memoire' => ['required', 'integer', 'min:0'],
            'swap' => ['required', 'integer', 'min:-1'],
            'disque' => ['required', 'integer', 'min:0'],
            'io' => ['required', 'integer', 'between:10,1000'],
            'cpu' => ['required', 'integer', 'min:0'],
            'bases_de_donnees' => ['required', 'integer', 'min:0'],
            'sauvegardes' => ['required', 'integer', 'min:0'],
            'ports' => ['required', 'integer', 'min:0'],
            'eggs' => ['required', 'array', 'min:1'],
            'eggs.*' => ['integer', 'exists:eggs,id'],
            'emplacements' => ['nullable', 'array'],
            'emplacements.*' => ['integer', 'exists:locations,id'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'ordre' => ['nullable', 'integer', 'min:0'],
        ], [
            'eggs.required' => 'Choisis au moins un jeu pour cette offre.',
            'prix.min' => 'Le prix minimum est de 0,50 (limite des fournisseurs de paiement).',
        ], [
            'nom' => 'nom', 'slug' => 'adresse', 'prix' => 'prix', 'memoire' => 'mémoire', 'disque' => 'disque',
            'cpu' => 'processeur', 'bases_de_donnees' => 'bases de données', 'sauvegardes' => 'sauvegardes',
        ]);

        [$intervalle, $nombre] = Format::PERIODES[$donnees['periode']];

        return [
            'nom' => trim($donnees['nom']),
            'slug' => $donnees['slug'],
            'description' => $donnees['description'] ?? null,
            'atouts' => $donnees['atouts'] ?? null,
            'prix' => (int) round(((float) $donnees['prix']) * 100),
            'periode' => $intervalle,
            'nombre_periodes' => $nombre,
            'memoire' => (int) $donnees['memoire'],
            'swap' => (int) $donnees['swap'],
            'disque' => (int) $donnees['disque'],
            'io' => (int) $donnees['io'],
            'cpu' => (int) $donnees['cpu'],
            'bases_de_donnees' => (int) $donnees['bases_de_donnees'],
            'sauvegardes' => (int) $donnees['sauvegardes'],
            'ports' => (int) $donnees['ports'],
            'eggs' => array_values(array_unique(array_map('intval', $donnees['eggs']))),
            'emplacements' => empty($donnees['emplacements']) ? null : array_values(array_unique(array_map('intval', $donnees['emplacements']))),
            'stock' => isset($donnees['stock']) && $donnees['stock'] !== '' ? (int) $donnees['stock'] : null,
            'mise_en_avant' => $request->boolean('mise_en_avant'),
            'active' => $request->boolean('active'),
            'ordre' => (int) ($donnees['ordre'] ?? 0),
        ];
    }

    /** Signale les jeux qui ne pourront pas être installés sans intervention. */
    private function avertirJeux(Offre $offre): void
    {
        $problemes = [];
        foreach (Egg::query()->with('variables')->whereIn('id', $offre->eggs ?? [])->get() as $egg) {
            if (($raison = $this->creation->verifierJeu($egg)) !== null) {
                $problemes[] = '« ' . e($egg->name) . ' » (' . e($raison) . ')';
            }
        }

        if ($problemes !== []) {
            $this->alert->warning('Ces jeux ne pourront pas être commandés tant que leurs variables obligatoires n’ont pas de valeur par défaut (Nests → jeu → Variables) : ' . implode(', ', $problemes) . '.')->flash();
        }
    }
}
