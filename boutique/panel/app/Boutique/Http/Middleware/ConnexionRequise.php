<?php

namespace Pterodactyl\Boutique\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Envoie les visiteurs non connectés vers la page de connexion du panel, en retenant la page
 * de la boutique où revenir ensuite (paramètre « suite », lu par le thème Nocturne).
 */
class ConnexionRequise
{
    public function handle(Request $request, Closure $next): mixed
    {
        if ($request->user() === null) {
            if ($request->expectsJson()) {
                abort(401);
            }
            $suite = $request->isMethod('GET') ? $request->getRequestUri() : '/boutique';

            return redirect('/auth/login?suite=' . rawurlencode($suite));
        }

        return $next($request);
    }

    /** Adresse de retour sûre : uniquement une page de la boutique de ce site. */
    public static function suite(?string $suite, string $defaut = '/'): string
    {
        return is_string($suite) && preg_match('#^/(boutique|accueil)(/[^\s\\\\]*)?(\?[^\s\\\\]*)?$#', $suite) === 1 ? $suite : $defaut;
    }
}
