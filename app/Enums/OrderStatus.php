<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending'; // En attente
    case PROCESSING = 'processing';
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
            self::PROCESSING => 'Validée'
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::PENDING => 'yellow',   
            self::PAID => 'green',       
            self::SHIPPED => 'blue',     
            self::DELIVERED => 'teal',  
            self::CANCELED => 'red',
            self::PROCESSING => 'gray',
        };
    }
}
