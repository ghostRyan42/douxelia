<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Enums\Product_status;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description',
        'price', 'stock', 'image', 'status','code','product_status'
    ];

    protected $attributes = [
        'status' => 'inactive',
        'product_status' => Product_status::NEW_ARRIVAL->value,
    ];

    protected $casts = [
        'product_status' => Product_status::class,
    ];
    

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function statuses()
    {
        return $this->hasMany(ProductStatus::class);
    }

    // Vérifier si un produit a un statut spécifique
    public function hasStatus(string $status): bool
    {
        return $this->statuses()->where('status', $status)->exists();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            $product->slug = Str::slug($product->name);
        });
    }
}