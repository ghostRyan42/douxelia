<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductStatus extends Model
{
    protected $table = 'product_status';
    protected $fillable = ['product_id', 'status'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

