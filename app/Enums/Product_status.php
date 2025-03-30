<?php

namespace App\Enums;

enum Product_status: string
{
    case FEATURED = 'featured';
    case TRENDING = 'trending';
    case SALES = 'sales';
    case NEW_ARRIVAL = 'new_arrival';
}

