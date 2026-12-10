<?php

namespace Pterodactyl\Boutique\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Pterodactyl\Boutique\Format;
use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Location;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\User;

/**
 * Abonnement d'un client à une offre, payé chez Stripe ou PayPal, et le serveur qui lui est lié.
 *
 * @property int $id
 * @property int $user_id
 * @property int|null $offre_id
 * @property string $offre_nom
 * @property int|null $egg_id
 * @property int|null $emplacement_id
 * @property string $nom_serveur
 * @property int|null $server_id
 * @property string $fournisseur stripe|paypal
 * @property string|null $reference_fournisseur identifiant de l'abonnement chez le fournisseur
 * @property string|null $client_fournisseur
 * @property string|null $reference_paiement session de paiement (Stripe) / abonnement (PayPal)
 * @property string $statut
 * @property int $prix
 * @property string $devise
 * @property string $periode
 * @property int $nombre_periodes
 * @property Carbon|null $fin_periode payé jusqu'à
 * @property Carbon|null $resilie_le
 * @property Carbon|null $suspendu_le
 * @property Carbon|null $creation_lancee_le
 * @property string|null $erreur_creation
 * @property User $user
 * @property Offre|null $offre
 * @property Server|null $server
 * @property Egg|null $egg
 */
class Abonnement extends Model
{
    public const EN_ATTENTE = 'en_attente';
    public const ACTIF = 'actif';
    public const IMPAYE = 'impaye';
    public const RESILIE = 'resilie';
    public const EXPIRE = 'expire';
    public const TERMINE = 'termine';

    /** Abonnements qui ont (ou auront) un serveur. */
    public const STATUTS_EN_COURS = [self::ACTIF, self::IMPAYE, self::RESILIE, self::EXPIRE];

    public const LIBELLES = [
        self::EN_ATTENTE => ['En attente de paiement', 'gris'],
        self::ACTIF => ['Actif', 'vert'],
        self::IMPAYE => ['Paiement en échec', 'orange'],
        self::RESILIE => ['Résilié', 'orange'],
        self::EXPIRE => ['Suspendu', 'rouge'],
        self::TERMINE => ['Terminé', 'gris'],
    ];

    public const FOURNISSEURS = ['stripe' => 'Stripe', 'paypal' => 'PayPal'];

    protected $table = 'boutique_abonnements';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'prix' => 'integer',
        'nombre_periodes' => 'integer',
        'fin_periode' => 'datetime',
        'resilie_le' => 'datetime',
        'suspendu_le' => 'datetime',
        'creation_lancee_le' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function offre(): BelongsTo
    {
        return $this->belongsTo(Offre::class, 'offre_id');
    }

    public function server(): BelongsTo
    {
        return $this->belongsTo(Server::class);
    }

    public function egg(): BelongsTo
    {
        return $this->belongsTo(Egg::class);
    }

    public function emplacement(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'emplacement_id');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class, 'abonnement_id')->latest('id');
    }

    public function libelleStatut(): string
    {
        if ($this->statut === self::ACTIF && $this->server_id === null) {
            return $this->erreur_creation ? 'Serveur en attente' : 'Création du serveur…';
        }

        return self::LIBELLES[$this->statut][0] ?? $this->statut;
    }

    /** vert | orange | rouge | gris */
    public function couleurStatut(): string
    {
        if ($this->statut === self::ACTIF && $this->server_id === null) {
            return 'orange';
        }

        return self::LIBELLES[$this->statut][1] ?? 'gris';
    }

    public function prixTexte(): string
    {
        return Format::prix($this->prix, $this->devise);
    }

    public function periodeTexte(): string
    {
        return Format::periode($this->periode, $this->nombre_periodes);
    }

    public function nomFournisseur(): string
    {
        return self::FOURNISSEURS[$this->fournisseur] ?? $this->fournisseur;
    }

    /** Le client peut-il résilier depuis son espace ? */
    public function resiliable(): bool
    {
        return in_array($this->statut, [self::ACTIF, self::IMPAYE], true) && $this->reference_fournisseur !== null;
    }

    /** Une résiliation « fin de période » peut-elle être annulée ? (Stripe uniquement) */
    public function reprenable(): bool
    {
        return $this->statut === self::RESILIE && $this->fournisseur === 'stripe' && $this->reference_fournisseur !== null
            && $this->fin_periode !== null && $this->fin_periode->isFuture();
    }
}
