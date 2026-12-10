<?php

namespace Pterodactyl\Boutique\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Pterodactyl\Boutique\Format;

/**
 * Paiement reçu (ou refusé) pour un abonnement. La référence est celle du fournisseur
 * (facture Stripe, transaction PayPal) : un même paiement n'est jamais compté deux fois.
 *
 * @property int $id
 * @property int $abonnement_id
 * @property string $fournisseur
 * @property string $reference
 * @property int $montant centimes
 * @property string $devise
 * @property string $statut paye|echoue
 * @property Carbon|null $paye_le
 * @property Abonnement $abonnement
 */
class Paiement extends Model
{
    public const PAYE = 'paye';
    public const ECHOUE = 'echoue';

    protected $table = 'boutique_paiements';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'montant' => 'integer',
        'paye_le' => 'datetime',
    ];

    public function abonnement(): BelongsTo
    {
        return $this->belongsTo(Abonnement::class, 'abonnement_id');
    }

    public function montantTexte(): string
    {
        return Format::prix($this->montant, $this->devise);
    }
}
