<?php

namespace Pterodactyl\Boutique\Console;

use Illuminate\Console\Command;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Paiements\Passerelles;
use Pterodactyl\Boutique\Reglages;
use Pterodactyl\Boutique\Services\Abonnements;

/**
 * Lancée toutes les 10 minutes par le planificateur du panel (cron « schedule:run ») :
 * suspend les serveurs dont la période payée est dépassée, supprime ceux arrivés au bout de la
 * durée de conservation et efface les commandes jamais payées.
 */
class VerifierAbonnements extends Command
{
    protected $signature = 'boutique:verifier';

    protected $description = 'Boutique : suspend les serveurs impayés, supprime les serveurs expirés et nettoie les commandes abandonnées.';

    public function handle(Abonnements $abonnements, Reglages $reglages, Passerelles $passerelles): int
    {
        $reglages->set('derniere_verification', (string) now()->getTimestamp());

        $grace = $reglages->int('delai_suspension');
        $suspendus = 0;
        Abonnement::query()
            ->whereIn('statut', [Abonnement::ACTIF, Abonnement::IMPAYE, Abonnement::RESILIE])
            ->whereNotNull('fin_periode')
            ->where('fin_periode', '<', now()->subHours($grace))
            ->lazyById(100)
            ->each(function (Abonnement $abonnement) use ($abonnements, &$suspendus) {
                try {
                    $abonnements->expirer($abonnement);
                    ++$suspendus;
                } catch (\Throwable $exception) {
                    report($exception);
                    $this->error("Abonnement n°{$abonnement->id} : " . $exception->getMessage());
                }
            });

        $supprimes = 0;
        $jours = $reglages->int('delai_suppression');
        if ($jours > 0) {
            Abonnement::query()
                ->where('statut', Abonnement::EXPIRE)
                ->whereNotNull('suspendu_le')
                ->where('suspendu_le', '<', now()->subDays($jours))
                ->lazyById(100)
                ->each(function (Abonnement $abonnement) use ($abonnements, $passerelles, &$supprimes) {
                    try {
                        $abonnements->terminer($abonnement, $passerelles->get($abonnement->fournisseur));
                        ++$supprimes;
                    } catch (\Throwable $exception) {
                        report($exception);
                        $this->error("Abonnement n°{$abonnement->id} : " . $exception->getMessage());
                    }
                });
        }

        // Commandes abandonnées sur la page de paiement.
        $abandonnes = Abonnement::query()
            ->where('statut', Abonnement::EN_ATTENTE)
            ->where('created_at', '<', now()->subDays(2))
            ->whereDoesntHave('paiements')
            ->delete();

        $this->info("Boutique : $suspendus serveur(s) suspendu(s), $supprimes supprimé(s), $abandonnes commande(s) abandonnée(s) effacée(s).");

        return self::SUCCESS;
    }
}
