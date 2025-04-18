<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CREDIT_CARD = 'credit_card';
    case PAYPAL = 'paypal';
    case ORANGE_MONEY = 'orange_money';
    case MOOV_MONEY = 'moov_money';
    case MTN_MONEY = 'mtn_money';
    case WAVE = 'wave';
    case BANK_TRANSFER = 'bank_transfer';
    case CASH_ON_DELIVERY = 'cash_on_delivery';

    public function label(): string
    {
        return match ($this) {
            self::CREDIT_CARD => 'Carte bancaire',
            self::PAYPAL => 'PayPal',
            self::ORANGE_MONEY => 'Orange Money',
            self::MOOV_MONEY => 'Orange Money',
            self::MTN_MONEY => 'MTN Money',
            self::WAVE => 'Wave',
            self::BANK_TRANSFER => 'Virement bancaire',
            self::CASH_ON_DELIVERY => 'Paiement à la livraison',
        };
    }
}
