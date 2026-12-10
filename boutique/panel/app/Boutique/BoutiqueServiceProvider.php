<?php

namespace Pterodactyl\Boutique;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Pterodactyl\Boutique\Console\VerifierAbonnements;
use Pterodactyl\Boutique\Http\Middleware\PageAccueil;
use Pterodactyl\Boutique\Paiements\Passerelles;

/**
 * Nocturne Boutique : page d'accueil, inscription, offres et abonnements (Stripe / PayPal).
 *
 * Enregistré dans config/app.php par boutique/install.sh.
 */
class BoutiqueServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Reglages::class);
        $this->app->singleton(Passerelles::class);

        // Les routes de la boutique doivent passer AVANT celles du panel : la route « /{react} »
        // de Pterodactyl intercepterait sinon /boutique et /inscription. Les callbacks « booting »
        // s'exécutent avant le démarrage de tous les fournisseurs, donc avant RouteServiceProvider.
        $this->app->booting(function () {
            $this->loadRoutesFrom(base_path('routes/boutique.php'));
        });
    }

    public function boot(Router $router): void
    {
        // Réglages disponibles dans toutes les vues de la boutique.
        View::composer('boutique.*', fn ($vue) => $vue->with('r', $this->app->make(Reglages::class)));

        // Menu « Boutique » dans la barre latérale de l'administration.
        if (!$this->app->runningInConsole() && $this->app['request']->is('admin', 'admin/*')) {
            MenuAdmin::activer($this->app->make('view'));
        }

        // Page d'accueil publique sur « / » pour les visiteurs non connectés.
        $router->pushMiddlewareToGroup('web', PageAccueil::class);

        if ($this->app->runningInConsole()) {
            $this->commands([VerifierAbonnements::class]);
        }

        // Le cron du panel (php artisan schedule:run, chaque minute) lance la vérification.
        $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
            $schedule->command('boutique:verifier')->everyTenMinutes()->withoutOverlapping();
        });
    }
}
