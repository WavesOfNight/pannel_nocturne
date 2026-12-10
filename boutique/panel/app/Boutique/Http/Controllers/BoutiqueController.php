<?php

namespace Pterodactyl\Boutique\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Models\Offre;
use Pterodactyl\Boutique\Paiements\PaiementException;
use Pterodactyl\Boutique\Paiements\Passerelles;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Boutique\Services\Abonnements;
use Pterodactyl\Boutique\Services\CreationServeur;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Models\Egg;

class BoutiqueController extends Controller
{
    public function __construct(
        private Reglages $reglages,
        private Passerelles $passerelles,
        private Abonnements $abonnements,
        private CreationServeur $creation,
    ) {
    }

    public function catalogue(Request $request): View
    {
        $offres = Offre::query()->visibles()->get();
        $jeux = collect();
        foreach ($offres as $offre) {
            foreach ($offre->jeux() as $egg) {
                $jeux->put($egg->id, $egg->name);
            }
        }

        $filtre = (int) $request->query('jeu', 0);
        if ($filtre > 0) {
            $offres = $offres->filter(fn (Offre $offre) => in_array($filtre, array_map('intval', $offre->eggs ?? []), true))->values();
        }

        return view('boutique.catalogue', [
            'offres' => $offres,
            'jeux' => $jeux->sort(),
            'filtre' => $filtre,
            'complet' => $offres->mapWithKeys(fn (Offre $offre) => [$offre->id => !$this->creation->disponible($offre)]),
        ]);
    }

    public function offre(Request $request, Offre $offre): View
    {
        abort_unless($offre->active || $request->user()?->root_admin, 404);

        $emplacements = $this->creation->emplacementsProposes($offre);

        return view('boutique.offre', [
            'offre' => $offre,
            'jeux' => $offre->jeux(),
            'emplacements' => $emplacements,
            'passerelles' => $this->passerelles->actives(),
            'disponible' => $this->creation->disponible($offre),
            'jeuChoisi' => (int) $request->query('jeu', 0),
        ]);
    }

    public function commander(Request $request, Offre $offre): RedirectResponse
    {
        abort_unless($offre->active, 404);

        $passerelles = $this->passerelles->actives();
        $emplacements = $this->creation->emplacementsProposes($offre);

        $donnees = $request->validate([
            'egg' => ['required', 'integer', Rule::in(array_map('intval', $offre->eggs ?? []))],
            'nom' => ['required', 'string', 'min:1', 'max:60'],
            'fournisseur' => ['required', Rule::in(array_keys($passerelles))],
            'emplacement' => ['nullable', 'integer', Rule::in($emplacements->pluck('id')->all())],
            'cgv' => [$this->reglages->get('cgv') !== '' ? 'accepted' : 'nullable'],
        ], [
            'egg.required' => 'Choisis un jeu.',
            'egg.in' => 'Ce jeu n’est pas proposé avec cette offre.',
            'nom.required' => 'Donne un nom à ton serveur.',
            'nom.max' => 'Le nom du serveur ne doit pas dépasser 60 caractères.',
            'fournisseur.required' => 'Choisis un moyen de paiement.',
            'fournisseur.in' => 'Ce moyen de paiement n’est pas disponible.',
            'cgv.accepted' => 'Tu dois accepter les conditions générales de vente.',
        ]);

        /** @var Egg $egg */
        $egg = Egg::query()->findOrFail((int) $donnees['egg']);
        $emplacement = isset($donnees['emplacement']) ? (int) $donnees['emplacement'] : null;

        if (!$this->creation->disponible($offre, $emplacement)) {
            return back()->withInput()->with('boutique:erreur', 'Cette offre est complète pour le moment' . ($emplacement ? ' à cet emplacement' : '') . '. Reviens un peu plus tard ou choisis une autre offre.');
        }
        if (($raison = $this->creation->verifierJeu($egg)) !== null) {
            Log::warning("Boutique : le jeu « {$egg->name} » ne peut pas être installé automatiquement ($raison).");

            return back()->withInput()->with('boutique:erreur', 'Ce jeu ne peut pas être installé automatiquement pour le moment. Choisis-en un autre ou contacte-nous.');
        }

        $abonnement = $this->abonnements->commander($request->user(), $offre, $egg, trim($donnees['nom']), $donnees['fournisseur'], $emplacement);

        try {
            $adresse = $passerelles[$donnees['fournisseur']]->demarrer($abonnement);
        } catch (\Throwable $exception) {
            $abonnement->delete();
            report($exception);

            return back()->withInput()->with('boutique:erreur', 'Le paiement n’a pas pu être lancé. Réessaie dans un instant ou choisis un autre moyen de paiement.'
                . ($request->user()->root_admin && $exception instanceof PaiementException ? ' (Admin : ' . $exception->getMessage() . ')' : ''));
        }

        return redirect()->away($adresse);
    }

    /** Retour du client après le paiement. */
    public function retour(Request $request, Abonnement $abonnement): RedirectResponse
    {
        $this->verifierProprietaire($request, $abonnement);

        try {
            $this->passerelles->get($abonnement->fournisseur)->confirmer($abonnement, $request);
        } catch (\Throwable $exception) {
            // Le webhook confirmera le paiement de son côté.
            report($exception);
        }

        return redirect()->route('boutique.merci', $abonnement->id);
    }

    public function merci(Request $request, Abonnement $abonnement): View
    {
        $this->verifierProprietaire($request, $abonnement);
        $abonnement->load('server', 'egg');

        return view('boutique.merci', ['abonnement' => $abonnement]);
    }

    /** Paiement abandonné chez le fournisseur. */
    public function annule(Request $request, Abonnement $abonnement): RedirectResponse
    {
        $this->verifierProprietaire($request, $abonnement);

        if ($abonnement->statut !== Abonnement::EN_ATTENTE) {
            // Déjà payée (par exemple dans un autre onglet) : rien n'a été annulé.
            return redirect()->route('boutique.abonnements');
        }

        // La commande n'est pas effacée ici : si le client revient en arrière et paie quand même,
        // le paiement doit retrouver sa commande. Les commandes jamais payées sont effacées au bout
        // de 2 jours par la tâche planifiée (après l'expiration des liens Stripe et PayPal).
        $offre = $abonnement->offre;
        $retour = $offre !== null ? redirect()->route('boutique.offre', $offre->slug) : redirect()->route('boutique.catalogue');

        return $retour
            ->withInput(array_filter([
                'egg' => $abonnement->egg_id,
                'nom' => $abonnement->nom_serveur,
                'fournisseur' => $abonnement->fournisseur,
                'emplacement' => $abonnement->emplacement_id,
            ], fn ($valeur) => $valeur !== null))
            ->with('boutique:info', 'Paiement annulé : aucun montant n’a été prélevé.');
    }

    private function verifierProprietaire(Request $request, Abonnement $abonnement): void
    {
        abort_unless($abonnement->user_id === $request->user()->id, 404);
    }
}
