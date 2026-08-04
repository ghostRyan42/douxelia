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
        'price', 'stock', 'image', 'status','code','product_status', 'promo_id'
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
        'image_url',
        'reduce_price',
        'rating',
        'review_stats'
    ];
    

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getRatingAttribute()
    {
        $reviews = $this->reviews;
        if ($reviews->isEmpty()) {
            return 0; // No reviews, no rating
        }

        $totalRating = $reviews->sum('rating');
        return round($totalRating / $reviews->count(), 1); 
    }

    public function getReviewStatsAttribute()
    {
        $reviews = $this->reviews;

        if ($reviews->isEmpty()) {
            return [];
        }

        $totalReviews = $reviews->count();
        $stats = [];

        for ($i = 1; $i <= 5; $i++) {
            $count = $reviews->where('rating', $i)->count();
            $stats["{$i}_star"] = round(($count / $totalReviews) * 100, 2);
        }

        return $stats;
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

    public function promotion() {
        return $this->belongsTo(Promotion::class, 'promo_id');
    }
    
    public function activePromotion()
    {
        return $this->belongsTo(Promotion::class, 'promo_id')
        ->where('is_active', true)
        ->where('date_start', '<=', now())
        ->where('date_end', '>=', now());
    }

    public function getReducePriceAttribute()
    {
        if ($this->activePromotion) {
            $discount = ($this->price * $this->activePromotion->reduction_percent) / 100;
            return round($this->price - $discount, 2);
        }
        return $this->price;
    }

    public function getDiscountedPrice()
    {
        if ($this->activePromotion) {
            $discount = ($this->price * $this->activePromotion->reduction_percent) / 100;
            return round($this->price - $discount, 2);
        }
        return $this->price;
    }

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
            $image_url = ProductImage::where('product_id', $this->id)
                ->where('is_main', true)
                ->first();
            return $image_url ?? asset('assets/default.png');
        }

        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        return asset('storage/' . $this->image);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            $product->slug = static::uniqueSlug($product->name);
        });
    }

    /**
     * `products.slug` est unique : deux articles peuvent porter le même nom,
     * pas le même slug. Sans suffixe, la création du second échouait.
     */
    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produit';
        $slug = $base;
        $suffix = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    
}