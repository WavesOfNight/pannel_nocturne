<?php

namespace Pterodactyl\Boutique\Services;

use Carbon\Carbon;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Models\Offre;
use Pterodactyl\Boutique\Models\Paiement;
use Pterodactyl\Boutique\Paiements\Passerelle;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\User;
use Pterodactyl\Services\Servers\ServerDeletionService;
use Pterodactyl\Services\Servers\SuspensionService;

/**
 * Cycle de vie d'un abonnement : commande, paiements, création du serveur, suspension, résiliation.
 *
 * Toutes les méthodes appelées par les fournisseurs de paiement peuvent l'être plusieurs fois pour un
 * même évènement (retour du client puis webhook, notifications renvoyées) : elles sont idempotentes.
 */
class Abonnements
{
    public function __construct(
        private ConnectionInterface $db,
        private CreationServeur $creation,
        private Courriers $courriers,
        private Reglages $reglages,
    ) {
    }

    public function commander(User $user, Offre $offre, Egg $egg, string $nomServeur, string $fournisseur, ?int $emplacement): Abonnement
    {
        return Abonnement::query()->create([
            'user_id' => $user->id,
            'offre_id' => $offre->id,
            'offre_nom' => $offre->nom,
            'egg_id' => $egg->id,
            'emplacement_id' => $emplacement,
            'nom_serveur' => $nomServeur,
            'fournisseur' => $fournisseur,
            'statut' => Abonnement::EN_ATTENTE,
            'prix' => $offre->prix,
            'devise' => $this->reglages->devise(),
            'periode' => $offre->periode,
            'nombre_periodes' => $offre->nombre_periodes,
        ]);
    }

    /**
     * Enregistre un paiement. Renvoie true s'il s'agit d'un paiement réussi qui n'était pas encore connu.
     */
    public function enregistrerPaiement(Abonnement $abonnement, string $fournisseur, string $reference, int $montant, string $devise, string $statut, ?Carbon $le = null): bool
    {
        $existant = Paiement::query()->where('fournisseur', $fournisseur)->where('reference', $reference)->first();
        if ($existant instanceof Paiement) {
            if ($existant->statut !== Paiement::PAYE && $statut === Paiement::PAYE) {
                // Facture d'abord refusée puis réglée (nouvelle tentative de prélèvement).
                $existant->update(['statut' => Paiement::PAYE, 'montant' => $montant, 'paye_le' => $le ?? now()]);

                return true;
            }

            return false;
        }

        try {
            Paiement::query()->create([
                'abonnement_id' => $abonnement->id,
                'fournisseur' => $fournisseur,
                'reference' => $reference,
                'montant' => $montant,
                'devise' => strtoupper($devise),
                'statut' => $statut,
                'paye_le' => $statut === Paiement::PAYE ? ($le ?? now()) : null,
            ]);
        } catch (QueryException) {
            return false; // Enregistré au même instant par une autre requête (retour + webhook).
        }

        return $statut === Paiement::PAYE;
    }

    /**
     * Un paiement a été validé chez le fournisseur : active l'abonnement, crée ou réactive le serveur.
     */
    public function paiementConfirme(Abonnement $abonnement, string $reference, ?string $client, ?Carbon $fin, bool $renouvellement): void
    {
        $creer = false;
        $reactiver = false;

        $abonnement = $this->db->transaction(function () use ($abonnement, $reference, $client, $fin, &$creer, &$reactiver) {
            /** @var Abonnement $abonnement */
            $abonnement = Abonnement::query()->lockForUpdate()->findOrFail($abonnement->id);
            if ($abonnement->statut === Abonnement::TERMINE) {
                return $abonnement;
            }

            // Date « payé jusqu'au » : celle du fournisseur, sans jamais reculer. Sans date fiable,
            // une période complète à partir d'aujourd'hui, seulement au tout premier paiement.
            $nouvelleFin = $abonnement->fin_periode;
            if ($fin !== null && $fin->isFuture()) {
                $nouvelleFin = $nouvelleFin !== null && $nouvelleFin->greaterThan($fin) ? $nouvelleFin : $fin;
            } elseif ($nouvelleFin === null) {
                $nouvelleFin = $abonnement->periode === 'year'
                    ? now()->addYears($abonnement->nombre_periodes)
                    : now()->addMonthsNoOverflow($abonnement->nombre_periodes);
            }

            $abonnement->fill([
                'reference_fournisseur' => $reference,
                'client_fournisseur' => $client ?? $abonnement->client_fournisseur,
                'fin_periode' => $nouvelleFin,
                'statut' => $abonnement->resilie_le !== null ? Abonnement::RESILIE : Abonnement::ACTIF,
            ]);

            if ($abonnement->suspendu_le !== null && $nouvelleFin->isFuture()) {
                $abonnement->suspendu_le = null;
                $reactiver = $abonnement->server_id !== null;
            }

            if ($abonnement->server_id === null && $abonnement->creation_lancee_le === null) {
                $abonnement->creation_lancee_le = now();
                $creer = true;
            }

            $abonnement->save();

            return $abonnement;
        });

        if ($reactiver) {
            $this->suspendre($abonnement, false);
            $this->courriers->reactivation($abonnement);
        }

        if ($creer) {
            $this->provisionner($abonnement);
        } elseif ($renouvellement && !$reactiver) {
            $this->courriers->paiementRecu($abonnement);
        }
    }

    public function paiementEchoue(Abonnement $abonnement, ?string $lien): void
    {
        $abonnement->refresh();
        if (in_array($abonnement->statut, [Abonnement::EN_ATTENTE, Abonnement::TERMINE], true)) {
            return;
        }
        if ($abonnement->statut === Abonnement::ACTIF) {
            $abonnement->update(['statut' => Abonnement::IMPAYE]);
        }

        $this->courriers->paiementEchoue($abonnement, $lien);
    }

    /**
     * Aligne l'état local sur celui du fournisseur (actif, impayé, résilié). Ne prolonge jamais
     * la période payée : seuls les paiements le font.
     */
    public function synchroniser(Abonnement $abonnement, ?string $etat, ?Carbon $fin): void
    {
        $abonnement->refresh();
        if ($etat === null || in_array($abonnement->statut, [Abonnement::EN_ATTENTE, Abonnement::TERMINE], true)) {
            return;
        }

        switch ($etat) {
            case Abonnement::RESILIE:
                if ($abonnement->resilie_le === null) {
                    $abonnement->update([
                        'statut' => $abonnement->statut === Abonnement::EXPIRE ? Abonnement::EXPIRE : Abonnement::RESILIE,
                        'resilie_le' => now(),
                    ]);
                    $this->courriers->resiliation($abonnement);
                }
                break;

            case Abonnement::IMPAYE:
                if ($abonnement->statut === Abonnement::ACTIF) {
                    $abonnement->update(['statut' => Abonnement::IMPAYE]);
                }
                break;

            case Abonnement::ACTIF:
                if (in_array($abonnement->statut, [Abonnement::RESILIE, Abonnement::IMPAYE], true)) {
                    $abonnement->update(['statut' => Abonnement::ACTIF, 'resilie_le' => null]);
                }
                break;
        }
    }

    /** Résiliation demandée par le client (fin de période) ou par un administrateur (immédiate possible). */
    public function resilier(Abonnement $abonnement, Passerelle $passerelle, bool $immediat): void
    {
        if ($abonnement->reference_fournisseur !== null) {
            $passerelle->resilier($abonnement, $immediat);
        }

        if (!$immediat) {
            $this->synchroniser($abonnement, Abonnement::RESILIE, null);

            return;
        }

        $abonnement->refresh();
        $abonnement->update(['resilie_le' => $abonnement->resilie_le ?? now(), 'fin_periode' => now()]);
        $this->expirer($abonnement, true);
    }

    /** Annule une résiliation programmée (Stripe). */
    public function reprendre(Abonnement $abonnement, Passerelle $passerelle): void
    {
        $passerelle->reprendre($abonnement);
        $abonnement->update(['statut' => Abonnement::ACTIF, 'resilie_le' => null]);
    }

    /** Crée le serveur de l'abonnement ; en cas d'échec, prévient le client et les administrateurs. */
    public function provisionner(Abonnement $abonnement): bool
    {
        $abonnement->refresh();
        if ($abonnement->server_id !== null) {
            return true;
        }

        try {
            $server = $this->creation->creer($abonnement);
        } catch (\Throwable $exception) {
            report($exception);
            $premiereErreur = $abonnement->erreur_creation === null;
            $abonnement->update(['erreur_creation' => mb_substr(CreationServeur::message($exception), 0, 2000)]);

            if ($premiereErreur) {
                $this->courriers->creationEnAttente($abonnement);
            }
            $this->courriers->alerteAdministrateurs($abonnement);

            return false;
        }

        $abonnement->update(['server_id' => $server->id, 'erreur_creation' => null]);
        $abonnement->setRelation('server', $server);
        $this->courriers->serveurPret($abonnement);

        return true;
    }

    /** Nouvelle tentative de création, lancée depuis l'administration. */
    public function relancerCreation(Abonnement $abonnement): bool
    {
        $abonnement->update(['creation_lancee_le' => now()]);

        return $this->provisionner($abonnement);
    }

    /**
     * Période payée dépassée (délai de grâce compris) ou résiliation immédiate : le serveur est suspendu.
     * Les fichiers sont conservés ; un paiement le réactive.
     */
    public function expirer(Abonnement $abonnement, bool $immediat = false): void
    {
        $abonnement->refresh();
        if ($abonnement->suspendu_le !== null || $abonnement->statut === Abonnement::TERMINE) {
            return;
        }

        $abonnement->update(['statut' => Abonnement::EXPIRE, 'suspendu_le' => now()]);
        $this->suspendre($abonnement, true);
        $this->courriers->suspension($abonnement, $immediat);
    }

    /** Suppression définitive du serveur après la durée de conservation. */
    public function terminer(Abonnement $abonnement, ?Passerelle $passerelle): void
    {
        $abonnement->refresh();
        if ($abonnement->statut === Abonnement::TERMINE) {
            return;
        }

        // Plus de prélèvement possible pour un serveur supprimé.
        if ($passerelle !== null && $abonnement->resilie_le === null && $abonnement->reference_fournisseur !== null) {
            try {
                $passerelle->resilier($abonnement, true);
            } catch (\Throwable $exception) {
                Log::warning('Boutique : résiliation chez ' . $abonnement->fournisseur . ' impossible pour l’abonnement #' . $abonnement->id . ' : ' . $exception->getMessage());
            }
        }

        $server = $abonnement->server;
        if ($server !== null) {
            app(ServerDeletionService::class)->withForce()->handle($server);
        }

        $abonnement->update(['statut' => Abonnement::TERMINE, 'server_id' => null, 'resilie_le' => $abonnement->resilie_le ?? now()]);
        if ($server !== null) {
            $this->courriers->suppression($abonnement, $server->name);
        }
    }

    private function suspendre(Abonnement $abonnement, bool $suspendre): void
    {
        $server = $abonnement->server()->first();
        if ($server === null || $server->isSuspended() === $suspendre) {
            return;
        }

        try {
            app(SuspensionService::class)->toggle($server, $suspendre ? SuspensionService::ACTION_SUSPEND : SuspensionService::ACTION_UNSUSPEND);
        } catch (\Throwable $exception) {
            // Wings injoignable : l'état est enregistré côté panel, il sera appliqué au redémarrage du nœud.
            report($exception);
        }
    }
}
