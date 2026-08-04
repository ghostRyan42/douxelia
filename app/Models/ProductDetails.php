<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetails extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'about',
        'sizes',
        'colors',
    ];

    /**
     * `sizes` et `colors` sont des listes JSON.
     *
     * On n'utilise pas le cast `array` : le back-office appelait `json_encode()`
     * en plus du cast, ce qui a produit en base des chaînes JSON doublement
     * encodées. L'accesseur décode donc jusqu'à retrouver une liste, et le
     * mutateur normalise ce qu'on lui donne (tableau *ou* chaîne JSON) avant
     * d'écrire une seule fois.
     */
    protected function sizes(): Attribute
    {
        return $this->listAttribute();
    }

    protected function colors(): Attribute
    {
        return $this->listAttribute();
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    private function listAttribute(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => self::toList($value),
            set: fn ($value) => json_encode(self::toList($value), JSON_UNESCAPED_UNICODE),
        );
    }

    /**
     * Ramène une valeur (tableau, chaîne JSON, ou chaîne JSON doublement
     * encodée) à une simple liste.
     */
    public static function toList(mixed $value): array
    {
        if (is_array($value)) {
            return array_values($value);
        }

        // Deux passes suffisent : une pour le JSON attendu, une pour l'encodage
        // en trop laissé par l'ancien code.
        for ($pass = 0; $pass < 2 && is_string($value) && trim($value) !== ''; $pass++) {
            $decoded = json_decode($value, true);

            if (is_array($decoded)) {
                return array_values($decoded);
            }

            if (! is_string($decoded)) {
                break;
            }

            $value = $decoded;
        }

        return [];
    }
}
