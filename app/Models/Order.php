<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Enums\OrderStatus;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'status', 'total_price','payment_method','cancelled_reason'
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'payment_method'=> PaymentMethod::class,
        // Date à laquelle le stock a été retiré du catalogue pour cette
        // commande ; nulle tant que la commande n'a pas été validée.
        'stock_applied_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}

