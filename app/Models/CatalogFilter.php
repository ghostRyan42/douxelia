<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Définition d'un filtre de la page catalogue.
 *
 * Les filtres ne sont plus codés en dur dans le composant Vue : l'admin choisit
 * lesquels afficher, dans quel ordre, et avec quel libellé. Les valeurs, elles,
 * sont calculées à partir du catalogue réel (voir CatalogFilterService).
 */
class CatalogFilter extends Model
{
    use HasFactory;

    /** Valeurs alimentées automatiquement depuis les produits. */
    public const SOURCE_COLOR = 'color';
    public const SOURCE_SIZE = 'size';
    public const SOURCE_PRICE = 'price';
    public const SOURCE_AVAILABILITY = 'availability';
    public const SOURCE_PROMOTION = 'promotion';
    public const SOURCE_RATING = 'rating';
    public const SOURCE_PRODUCT_STATUS = 'product_status';
    /** Valeurs saisies à la main par l'admin. */
    public const SOURCE_CUSTOM = 'custom';

    protected $fillable = [
        'key', 'label', 'source', 'type', 'options', 'is_active', 'is_multiple', 'position',
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
        'is_multiple' => 'boolean',
        'position' => 'integer',
    ];

    /**
     * Sources disponibles et le type de filtre qu'elles produisent.
     */
    public static function sources(): array
    {
        return [
            self::SOURCE_COLOR => ['label' => 'Couleurs des produits', 'type' => 'options'],
            self::SOURCE_SIZE => ['label' => 'Tailles des produits', 'type' => 'options'],
            self::SOURCE_PRICE => ['label' => 'Fourchette de prix', 'type' => 'range'],
            self::SOURCE_AVAILABILITY => ['label' => 'Disponibilité (stock)', 'type' => 'options'],
            self::SOURCE_PROMOTION => ['label' => 'En promotion', 'type' => 'toggle'],
            self::SOURCE_RATING => ['label' => 'Note minimale', 'type' => 'rating'],
            self::SOURCE_PRODUCT_STATUS => ['label' => 'Mise en avant (nouveauté, tendance...)', 'type' => 'options'],
            self::SOURCE_CUSTOM => ['label' => 'Liste de valeurs personnalisée', 'type' => 'options'],
        ];
    }

    /**
     * Configuration par défaut : des filtres qui correspondent réellement à une
     * boutique de prêt-à-porter (couleur, taille, prix, dispo, promo, note),
     * et non aux filtres « marque / modèle » hérités du template d'origine.
     *
     * Utilisée tant que l'admin n'a rien enregistré.
     */
    public static function defaults(): array
    {
        return [
            ['key' => 'couleur', 'label' => 'Couleur', 'source' => self::SOURCE_COLOR, 'type' => 'options', 'is_multiple' => true, 'position' => 1],
            ['key' => 'taille', 'label' => 'Taille', 'source' => self::SOURCE_SIZE, 'type' => 'options', 'is_multiple' => true, 'position' => 2],
            ['key' => 'prix', 'label' => 'Fourchette de prix', 'source' => self::SOURCE_PRICE, 'type' => 'range', 'is_multiple' => false, 'position' => 3],
            ['key' => 'disponibilite', 'label' => 'Disponibilité', 'source' => self::SOURCE_AVAILABILITY, 'type' => 'options', 'is_multiple' => false, 'position' => 4],
            ['key' => 'promotion', 'label' => 'Promotions', 'source' => self::SOURCE_PROMOTION, 'type' => 'toggle', 'is_multiple' => false, 'position' => 5],
            ['key' => 'note', 'label' => 'Note minimale', 'source' => self::SOURCE_RATING, 'type' => 'rating', 'is_multiple' => false, 'position' => 6],
        ];
    }

    /**
     * Les filtres configurés, ou la configuration par défaut si l'admin n'a
     * encore rien défini (et si la table n'existe pas encore).
     *
     * @return \Illuminate\Support\Collection<int, array>
     */
    public static function configured()
    {
        $stored = rescue(
            fn () => self::query()->orderBy('position')->orderBy('id')->get(),
            null,
            false
        );

        // Repli sur les défauts uniquement si l'admin n'a jamais rien configuré :
        // désactiver explicitement tous les filtres doit tous les masquer.
        if ($stored === null || $stored->isEmpty()) {
            return collect(self::defaults())->map(fn ($filter) => array_merge($filter, [
                'options' => null,
                'is_active' => true,
            ]));
        }

        return $stored->where('is_active', true)->values()->map(fn (self $filter) => [
            'key' => $filter->key,
            'label' => $filter->label,
            'source' => $filter->source,
            'type' => $filter->type,
            'options' => $filter->options,
            'is_multiple' => $filter->is_multiple,
            'position' => $filter->position,
            'is_active' => $filter->is_active,
        ]);
    }
}
