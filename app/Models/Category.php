<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description','image'];
    protected $appends = [ 'image_url'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

// public function images()
// {
//     return $this->hasMany(CategoryImage::class);
// }


    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return asset('assets/logo/logo_douxelia.png'); 
        }

        if (filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }

        // Sinon, on considère que c'est un chemin du storage
        return asset('storage/' . $this->image);
    }
}

