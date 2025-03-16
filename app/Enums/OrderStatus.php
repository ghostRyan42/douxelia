<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending'; // En attente
    case PAID = 'paid'; // Payée
    case SHIPPED = 'shipped'; // Expédiée
    case DELIVERED = 'delivered'; // Livrée
    case CANCELED = 'canceled'; // Annulée

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::PAID => 'Payée',
            self::SHIPPED => 'Expédiée',
            self::DELIVERED => 'Livrée',
            self::CANCELED => 'Annulée',
        };
    }
}
