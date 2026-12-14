<?php

namespace App\Enums;

enum PayrollStatus: string
{
    case UNPAID = 'unpaid';
    case ADVANCE_PAID = 'advance_paid';
    case PARTIALLY_PAID = 'partially_paid';
    case FULLY_PAID = 'fully_paid';

    public function label(): string
    {
        return match($this) {
            self::UNPAID => 'Unpaid',
            self::ADVANCE_PAID => 'Advance Paid',
            self::PARTIALLY_PAID => 'Partially Paid',
            self::FULLY_PAID => 'Fully Paid',
        };
    }
}
