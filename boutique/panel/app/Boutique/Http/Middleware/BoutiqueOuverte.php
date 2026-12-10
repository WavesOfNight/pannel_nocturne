<?php

namespace Pterodactyl\Boutique\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Pterodactyl\Boutique\Reglages;

/**
 * Boutique fermée dans les réglages : les pages publiques renvoient une erreur 404,
 * sauf pour les administrateurs, qui peuvent la prévisualiser.
 */
class BoutiqueOuverte
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!app(Reglages::class)->bool('active') && !$request->user()?->root_admin) {
            abort(404);
        }

        return $next($request);
    }
}
