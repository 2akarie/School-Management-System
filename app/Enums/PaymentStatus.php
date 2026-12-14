<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING = 'pending';
    case COMPLETED = 'completed';
    case VOIDED = 'voided';
    case FAILED = 'failed';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::COMPLETED => 'Completed',
            self::VOIDED => 'Voided',
            self::FAILED => 'Failed',
        };
    }

    public function badgeColor(): string
    {
        return match($this) {
            self::PENDING => 'yellow',
            self::COMPLETED => 'green',
            self::VOIDED => 'red',
            self::FAILED => 'gray',
        };
    }
}
