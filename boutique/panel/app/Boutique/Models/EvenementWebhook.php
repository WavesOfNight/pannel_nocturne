<?php

namespace Pterodactyl\Boutique\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

/**
 * Notifications (webhooks) déjà traitées : Stripe et PayPal renvoient parfois plusieurs fois la même.
 *
 * @property int $id
 * @property string $fournisseur
 * @property string $identifiant
 * @property string $type
 */
class EvenementWebhook extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'boutique_evenements';

    protected $guarded = ['id', 'created_at'];

    public static function dejaTraite(string $fournisseur, string $identifiant): bool
    {
        return static::query()->where('fournisseur', $fournisseur)->where('identifiant', $identifiant)->exists();
    }

    public static function marquer(string $fournisseur, string $identifiant, string $type): void
    {
        try {
            static::query()->create(['fournisseur' => $fournisseur, 'identifiant' => $identifiant, 'type' => mb_substr($type, 0, 191)]);
        } catch (QueryException) {
            // Deux livraisons simultanées du même événement : la seconde n'a rien à enregistrer.
        }
    }
}
