<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Newsletter extends Model
{
    use HasFactory;

    protected $fillable = ['email', 'isVerified'];

    protected $casts = [
        'isVerified' => 'boolean',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($newsletter) {
            $newsletter->verification_token = Str::uuid(); // ou Str::random(32)
        });
    }

}
