<?php

namespace Pterodactyl\Boutique\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Pterodactyl\Boutique\Format;
use Pterodactyl\Models\Egg;

/**
 * Offre d'abonnement : ressources du serveur, jeux proposés, prix et période de facturation.
 *
 * @property int $id
 * @property string $slug
 * @property string $nom
 * @property string|null $description
 * @property string|null $atouts
 * @property int $prix centimes, par période
 * @property string $periode month|year
 * @property int $nombre_periodes
 * @property int $memoire Mo
 * @property int $swap Mo
 * @property int $disque Mo
 * @property int $io
 * @property int $cpu %
 * @property int $bases_de_donnees
 * @property int $sauvegardes
 * @property int $ports ports supplémentaires que le client peut ajouter
 * @property array $eggs
 * @property array|null $emplacements
 * @property int|null $stock
 * @property bool $mise_en_avant
 * @property bool $active
 * @property int $ordre
 */
class Offre extends Model
{
    protected $table = 'boutique_offres';

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'prix' => 'integer',
        'nombre_periodes' => 'integer',
        'memoire' => 'integer',
        'swap' => 'integer',
        'disque' => 'integer',
        'io' => 'integer',
        'cpu' => 'integer',
        'bases_de_donnees' => 'integer',
        'sauvegardes' => 'integer',
        'ports' => 'integer',
        'eggs' => 'array',
        'emplacements' => 'array',
        'stock' => 'integer',
        'mise_en_avant' => 'boolean',
        'active' => 'boolean',
        'ordre' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function abonnements(): HasMany
    {
        return $this->hasMany(Abonnement::class, 'offre_id');
    }

    public function scopeVisibles(Builder $requete): Builder
    {
        return $requete->where('active', true)->orderBy('ordre')->orderBy('prix');
    }

    /** Abonnements qui occupent une place (pour le stock). */
    public function abonnementsEnCours(): int
    {
        return $this->abonnements()->whereIn('statut', Abonnement::STATUTS_EN_COURS)->count();
    }

    /** @return Collection<int, Egg> */
    public function jeux(): Collection
    {
        $ids = array_map('intval', $this->eggs ?? []);

        return Egg::query()->with('nest')->whereIn('id', $ids === [] ? [0] : $ids)->orderBy('name')->get();
    }

    public function prixTexte(?string $devise = null): string
    {
        return Format::prix($this->prix, $devise ?? app(\Pterodactyl\Boutique\Reglages::class)->devise());
    }

    public function periodeTexte(): string
    {
        return Format::periode($this->periode, $this->nombre_periodes);
    }

    /** @return list<string> */
    public function listeAtouts(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->atouts) ?: [])));
    }

    /**
     * Caractéristiques affichées sur les cartes d'offre.
     *
     * @return list<array{icone: string, texte: string}>
     */
    public function caracteristiques(): array
    {
        $liste = [
            ['icone' => 'ram', 'texte' => Format::taille($this->memoire) . ' de mémoire'],
            ['icone' => 'cpu', 'texte' => 'Processeur : ' . Format::cpu($this->cpu)],
            ['icone' => 'disque', 'texte' => Format::taille($this->disque) . ' de stockage SSD'],
        ];
        if ($this->bases_de_donnees > 0) {
            $liste[] = ['icone' => 'base', 'texte' => $this->bases_de_donnees . ' base' . ($this->bases_de_donnees > 1 ? 's' : '') . ' de données'];
        }
        if ($this->sauvegardes > 0) {
            $liste[] = ['icone' => 'sauvegarde', 'texte' => $this->sauvegardes . ' sauvegarde' . ($this->sauvegardes > 1 ? 's' : '')];
        }
        if ($this->ports > 0) {
            $liste[] = ['icone' => 'port', 'texte' => '1 + ' . $this->ports . ' port' . ($this->ports > 1 ? 's' : '') . ' réseau'];
        }

        return $liste;
    }
}
