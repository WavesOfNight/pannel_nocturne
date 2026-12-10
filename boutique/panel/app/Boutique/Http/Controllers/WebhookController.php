<?php

namespace Pterodactyl\Boutique\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Pterodactyl\Boutique\Paiements\Passerelles;
use Pterodactyl\Boutique\Paiements\SignatureInvalide;
use Pterodactyl\Http\Controllers\Controller;

/**
 * Notifications envoyées par Stripe et PayPal (paiements, renouvellements, résiliations).
 * Une erreur renvoie un code 500 : le fournisseur renverra la notification plus tard.
 */
class WebhookController extends Controller
{
    public function __construct(private Passerelles $passerelles)
    {
    }

    public function stripe(Request $request): JsonResponse
    {
        return $this->traiter('stripe', $request);
    }

    public function paypal(Request $request): JsonResponse
    {
        return $this->traiter('paypal', $request);
    }

    private function traiter(string $fournisseur, Request $request): JsonResponse
    {
        try {
            $this->passerelles->get($fournisseur)->webhook($request);
        } catch (SignatureInvalide $exception) {
            Log::warning("Boutique : notification $fournisseur refusée : " . $exception->getMessage());

            return response()->json(['erreur' => $exception->getMessage()], 400);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json(['erreur' => 'Traitement impossible pour le moment.'], 500);
        }

        return response()->json(['recu' => true]);
    }
}
