<?php

namespace Pterodactyl\Boutique\Http\Controllers\Admin;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Paiements\Passerelles;
use Pterodactyl\Boutique\Services\Abonnements;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Models\Server;

class AbonnementsController extends Controller
{
    public function __construct(private AlertsMessageBag $alert, private Abonnements $abonnements, private Passerelles $passerelles)
    {
    }

    public function index(Request $request): View
    {
        $statut = (string) $request->query('statut', '');
        $recherche = trim((string) $request->query('q', ''));

        $requete = Abonnement::query()->with(['user', 'server', 'egg'])->latest('id');
        if ($statut === 'a_creer') {
            $requete->whereIn('statut', [Abonnement::ACTIF, Abonnement::IMPAYE, Abonnement::RESILIE])->whereNull('server_id');
        } elseif (array_key_exists($statut, Abonnement::LIBELLES)) {
            $requete->where('statut', $statut);
        } else {
            $requete->where('statut', '!=', Abonnement::EN_ATTENTE);
        }

        if ($recherche !== '') {
            $requete->where(function ($sous) use ($recherche) {
                $sous->where('nom_serveur', 'like', "%$recherche%")
                    ->orWhere('offre_nom', 'like', "%$recherche%")
                    ->orWhere('reference_fournisseur', $recherche)
                    ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%$recherche%")->orWhere('email', 'like', "%$recherche%"));
                if (ctype_digit($recherche)) {
                    $sous->orWhere('id', (int) $recherche);
                }
            });
        }

        return view('boutique.admin.abonnements.index', [
            'abonnements' => $requete->paginate(25)->withQueryString(),
            'statut' => $statut,
            'recherche' => $recherche,
        ]);
    }

    public function show(Abonnement $abonnement): View
    {
        $abonnement->load(['user', 'server', 'egg', 'offre', 'emplacement', 'paiements']);

        return view('boutique.admin.abonnements.show', ['abonnement' => $abonnement]);
    }

    public function relancer(Abonnement $abonnement): RedirectResponse
    {
        if ($abonnement->server_id !== null) {
            $this->alert->info('Cet abonnement a déjà un serveur.')->flash();
        } elseif (!in_array($abonnement->statut, [Abonnement::ACTIF, Abonnement::IMPAYE, Abonnement::RESILIE], true)) {
            $this->alert->danger('Seul un abonnement payé peut recevoir un serveur.')->flash();
        } elseif ($this->abonnements->relancerCreation($abonnement)) {
            $this->alert->success('Serveur créé : le client a été prévenu par e-mail.')->flash();
        } else {
            $this->alert->danger('La création a encore échoué : ' . e((string) $abonnement->fresh()->erreur_creation))->flash();
        }

        return redirect()->route('admin.boutique.abonnements.show', $abonnement->id);
    }

    public function lier(Request $request, Abonnement $abonnement): RedirectResponse
    {
        $donnees = $request->validate(['serveur' => ['required', 'string', 'max:36']]);
        // ID numérique (liste des serveurs de l'admin) ou identifiant court / UUID (adresse du serveur dans le panel).
        $cle = trim($donnees['serveur']);
        $server = ctype_digit($cle)
            ? Server::query()->find((int) $cle)
            : Server::query()->where('uuidShort', $cle)->orWhere('uuid', $cle)->first();

        if ($server === null) {
            $this->alert->danger('Aucun serveur ne correspond à « ' . e($cle) . ' ».')->flash();
        } elseif ($server->owner_id !== $abonnement->user_id) {
            $this->alert->danger('Ce serveur appartient à un autre utilisateur.')->flash();
        } elseif (Abonnement::query()->where('server_id', $server->id)->where('id', '!=', $abonnement->id)->exists()) {
            $this->alert->danger('Ce serveur est déjà lié à un autre abonnement.')->flash();
        } else {
            $abonnement->update(['server_id' => $server->id, 'erreur_creation' => null, 'creation_lancee_le' => $abonnement->creation_lancee_le ?? now()]);
            $this->alert->success('Serveur « ' . e($server->name) . ' » lié à l’abonnement.')->flash();
        }

        return redirect()->route('admin.boutique.abonnements.show', $abonnement->id);
    }

    public function resilier(Request $request, Abonnement $abonnement): RedirectResponse
    {
        $mode = (string) $request->input('mode', 'fin');

        try {
            if ($mode === 'supprimer') {
                $this->abonnements->terminer($abonnement, $this->passerelles->get($abonnement->fournisseur));
                $this->alert->success('Abonnement terminé et serveur supprimé.')->flash();
            } elseif ($mode === 'immediat') {
                $this->abonnements->resilier($abonnement, $this->passerelles->get($abonnement->fournisseur), true);
                $this->alert->success('Abonnement résilié immédiatement : le serveur est suspendu.')->flash();
            } else {
                if (!$abonnement->resiliable()) {
                    $this->alert->warning('Cet abonnement n’est pas en cours de prélèvement.')->flash();
                } else {
                    $this->abonnements->resilier($abonnement, $this->passerelles->get($abonnement->fournisseur), false);
                    $this->alert->success('Résiliation enregistrée : le serveur reste actif jusqu’à la fin de la période payée.')->flash();
                }
            }
        } catch (\Throwable $exception) {
            report($exception);
            $this->alert->danger('Action impossible : ' . e($exception->getMessage()))->flash();
        }

        return redirect()->route('admin.boutique.abonnements.show', $abonnement->id);
    }

    public function synchroniser(Request $request, Abonnement $abonnement): RedirectResponse
    {
        try {
            $this->passerelles->get($abonnement->fournisseur)->confirmer($abonnement, $request);
            $this->alert->success('État relu chez ' . $abonnement->nomFournisseur() . '.')->flash();
        } catch (\Throwable $exception) {
            report($exception);
            $this->alert->danger('Lecture impossible : ' . e($exception->getMessage()))->flash();
        }

        return redirect()->route('admin.boutique.abonnements.show', $abonnement->id);
    }
}
