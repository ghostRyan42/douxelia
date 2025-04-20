<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'rating', 'comment'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

<<<<<<< HEAD
    public function products()
=======
    public function product()
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    {
        return $this->belongsTo(Product::class);
    }
}

