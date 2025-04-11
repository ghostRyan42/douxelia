<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Enums\Product_status;
use Illuminate\Support\Facades\Auth;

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

    protected $appends = [
        'is_favorite',
        'image_url'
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

<<<<<<< HEAD
    public function promotion() {
        return $this->belongsTo(Promotion::class, 'promo_id');
    }
    
    public function activePromotion()
{
    return $this->belongsTo(Promotion::class, 'promo_id')->where('is_active', true);
}

public function getDiscountedPrice()
{
    if ($this->activePromotion) {
        $discount = ($this->price * $this->activePromotion->reduction_percent) / 100;
        return round($this->price - $discount, 2);
    }
    return $this->price;
}

=======
    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function details()
    {
        return $this->hasOne(ProductDetails::class);
    }

    public function getIsFavoriteAttribute()
    {
        $userId = Auth::id();
        return $userId ? $this->favorites()->where('user_id', $userId)->exists() : false;
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('assets/default.png'); 
        }

        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        // Sinon, on considère que c'est un chemin du storage
        return asset('storage/' . $this->image);
    }
>>>>>>> 4279b1eaffc7f671bae687079338ade7e16ba03d

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            $product->slug = Str::slug($product->name);
        });
    }

    
}