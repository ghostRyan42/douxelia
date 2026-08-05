<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    protected $fillable = ['reduction_percent', 'date_start', 'date_end', 'is_active','libelle'];

    protected $casts = [
        // Sans cela, l'indicateur remonte en entier jusqu'au front.
        'is_active' => 'boolean',
        'date_start' => 'datetime',
        'date_end' => 'datetime',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'promo_id');
    }
}
