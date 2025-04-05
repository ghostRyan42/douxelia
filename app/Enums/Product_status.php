<?php

namespace App\Enums;

enum Product_status: string
{
    case FEATURED = 'featured';
    case TRENDING = 'trending';
    case SALES = 'sales';
    case NEW_ARRIVAL = 'new_arrival';

    public function label(): string
    {
        return match ($this) {
            self::NEW_ARRIVAL => 'Nouveau',
            self::SALES => 'Vente',
            self::TRENDING => 'Tendance',
            self::FEATURED => 'En vedette',
        };
    }
}

