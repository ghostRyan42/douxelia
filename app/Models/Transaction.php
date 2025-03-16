<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['payment_id', 'amount', 'status', 'metadata'];

    protected $casts = [
        'metadata' => 'array',
        'status' => PaymentStatus::class,
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }
}

