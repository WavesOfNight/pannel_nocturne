<?php

namespace Pterodactyl\Boutique\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Pterodactyl\Boutique\Http\Controllers\AccueilController;
use Pterodactyl\Boutique\Reglages;

/**
 * Affiche la page d'accueil publique sur « / » aux visiteurs non connectés, à la place de la
 * redirection vers la page de connexion. Les utilisateurs connectés gardent leur tableau de bord.
 */
class PageAccueil
{
    public function handle(Request $request, Closure $next): mixed
    {
        if ($request->getPathInfo() !== '/' || !$request->isMethod('GET') || $request->expectsJson() || $request->user() !== null) {
            return $next($request);
        }

        try {
            if (app(Reglages::class)->bool('accueil')) {
                return response(app(AccueilController::class)->index());
            }
        } catch (\Throwable $exception) {
            // Boutique pas encore migrée ou erreur d'affichage : le panel reste accessible.
            report($exception);
        }

        return $next($request);
    }
}
