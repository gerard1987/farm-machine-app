<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Open = 'open';
    case Processing = 'processing';
    case Received = 'received';

    /**
     * Get the human readable label for the payment status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Open => 'Betaling open',
            self::Processing => 'Betaling in behandeling',
            self::Received => 'Betaling ontvangen',
        };
    }
}
