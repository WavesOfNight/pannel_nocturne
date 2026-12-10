<?php

namespace Pterodactyl\Boutique\Services;

use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Pterodactyl\Boutique\Models\Abonnement;
use Pterodactyl\Boutique\Models\Offre;
use Pterodactyl\Exceptions\Model\DataValidationException;
use Pterodactyl\Exceptions\Service\Deployment\NoViableNodeException;
use Pterodactyl\Models\Allocation;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Location;
use Pterodactyl\Models\Objects\DeploymentObject;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;
use Pterodactyl\Services\Deployment\FindViableNodesService;
use Pterodactyl\Services\Servers\ServerCreationService;
use Pterodactyl\Services\Servers\VariableValidatorService;

/**
 * Création automatique du serveur d'un abonnement, avec le déploiement automatique de Pterodactyl
 * (nœud public avec assez de mémoire et de disque, puis un port libre).
 */
class CreationServeur
{
    public function creer(Abonnement $abonnement): Server
    {
        $offre = $abonnement->offre;
        if (!$offre instanceof Offre) {
            throw new \RuntimeException('L’offre de cet abonnement a été supprimée : crée le serveur à la main.');
        }

        $egg = $abonnement->egg;
        if (!$egg instanceof Egg) {
            throw new \RuntimeException('Le jeu choisi n’existe plus sur le panel.');
        }
        $egg->loadMissing('variables');

        $images = array_values($egg->docker_images ?? []);
        if ($images === []) {
            throw new \RuntimeException("Le jeu « {$egg->name} » n’a aucune image Docker.");
        }

        $deploiement = (new DeploymentObject())
            ->setDedicated(false)
            ->setLocations($this->emplacements($offre, $abonnement->emplacement_id))
            ->setPorts([]);

        return app(ServerCreationService::class)->handle([
            'name' => $abonnement->nom_serveur,
            'description' => 'Abonnement n°' . $abonnement->id . ' — ' . $abonnement->offre_nom,
            'owner_id' => $abonnement->user_id,
            'egg_id' => $egg->id,
            'nest_id' => $egg->nest_id,
            'image' => $images[0],
            'startup' => $egg->startup,
            'environment' => $this->environnement($egg),
            'memory' => $offre->memoire,
            'swap' => $offre->swap,
            'disk' => $offre->disque,
            'io' => $offre->io,
            'cpu' => $offre->cpu,
            'threads' => null,
            'oom_disabled' => true,
            'skip_scripts' => false,
            'start_on_completion' => true,
            'database_limit' => $offre->bases_de_donnees,
            // Pterodactyl compte le port principal dans la limite : « 1 + N ports » = N + 1.
            'allocation_limit' => $offre->ports + 1,
            'backup_limit' => $offre->sauvegardes,
            'external_id' => 'boutique-' . $abonnement->id,
        ], $deploiement);
    }

    /** Valeurs par défaut des variables du jeu. */
    public function environnement(Egg $egg): array
    {
        $egg->loadMissing('variables');

        return $egg->variables
            ->mapWithKeys(fn ($variable) => [$variable->env_variable => $variable->default_value ?? ''])
            ->all();
    }

    /**
     * Le jeu peut-il être installé sans intervention ? Renvoie null si oui, sinon la raison
     * (par exemple une variable obligatoire sans valeur par défaut, comme un jeton Steam).
     */
    public function verifierJeu(Egg $egg): ?string
    {
        if (empty($egg->docker_images)) {
            return 'aucune image Docker';
        }

        try {
            app(VariableValidatorService::class)->setUserLevel(User::USER_LEVEL_ADMIN)->handle($egg->id, $this->environnement($egg));
        } catch (ValidationException $exception) {
            $noms = $egg->variables->keyBy(fn ($variable) => 'environment.' . $variable->env_variable);
            $manquantes = collect(array_keys($exception->errors()))
                ->map(fn ($cle) => $noms->get($cle)?->name ?? $cle)
                ->implode(', ');

            return 'variable(s) à renseigner : ' . $manquantes;
        }

        return null;
    }

    /** Reste-t-il de la place pour cette offre (stock, nœuds et ports libres) ? */
    public function disponible(Offre $offre, ?int $emplacement = null): bool
    {
        if ($offre->stock !== null && $offre->abonnementsEnCours() >= $offre->stock) {
            return false;
        }

        try {
            $noeuds = app(FindViableNodesService::class)
                ->setLocations($this->emplacements($offre, $emplacement))
                ->setDisk($offre->disque)
                ->setMemory($offre->memoire)
                ->handle();
        } catch (NoViableNodeException) {
            return false;
        }

        return Allocation::query()->whereNull('server_id')->whereIn('node_id', $noeuds->pluck('id')->all())->exists();
    }

    /**
     * Emplacements que le client peut choisir pour cette offre.
     *
     * @return Collection<int, Location>
     */
    public function emplacementsProposes(Offre $offre): Collection
    {
        $requete = Location::query()
            ->whereHas('nodes', fn ($noeuds) => $noeuds->where('public', true))
            ->orderBy('long')
            ->orderBy('short');

        if (!empty($offre->emplacements)) {
            $requete->whereIn('id', array_map('intval', $offre->emplacements));
        }

        return $requete->get();
    }

    /** @return list<int> */
    private function emplacements(Offre $offre, ?int $choisi): array
    {
        $autorises = array_map('intval', $offre->emplacements ?? []);
        if ($choisi !== null && ($autorises === [] || in_array($choisi, $autorises, true))) {
            return [$choisi];
        }

        return $autorises;
    }

    /** Message lisible pour une erreur de création (affiché dans l'administration). */
    public static function message(\Throwable $exception): string
    {
        if ($exception instanceof ValidationException) {
            return 'Données refusées : ' . implode(' ', $exception->validator->errors()->all());
        }
        if ($exception instanceof DataValidationException) {
            return 'Données refusées : ' . implode(' ', $exception->getValidator()->errors()->all());
        }

        // Pterodactyl ajoute « (request_id: …) » même quand l'identifiant est vide.
        $message = trim(preg_replace('/\s*\(request_id\s*:\s*\)/u', '', $exception->getMessage()));
        $type = class_basename($exception);

        return match ($type) {
            'NoViableNodeException' => 'Aucun nœud public n’a assez de mémoire ou de disque pour cette offre. ' . $message,
            'NoViableAllocationException' => 'Plus aucun port libre sur les nœuds disponibles : ajoute des allocations. ' . $message,
            'DaemonConnectionException' => 'Le nœud (Wings) n’a pas répondu ; le serveur n’a pas été créé. ' . $message,
            default => $message !== '' ? $message : $type,
        };
    }
}
