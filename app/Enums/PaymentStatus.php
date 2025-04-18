<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING = 'pending'; // En attente
    case COMPLETED = 'completed'; // Terminé
    case FAILED = 'failed'; // Échoué
    case REFUNDED = 'refunded'; // Remboursé

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'En attente',
            self::COMPLETED => 'Terminé',
            self::FAILED => 'Échoué',
            self::REFUNDED => 'Remboursé',
        };
    }

     public static function getValues(): array
     {
         return array_map(fn($enum) => $enum->value, self::cases());
     }
}
