<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = [
        'school_name',
        'school_code',
        'logo_path',
        'address',
        'phone',
        'email',
        'currency_code',
        'currency_symbol',
        'decimal_precision',
        'current_academic_year_id',
        'current_term_id',
    ];

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'school_name' => 'Grand Horizon Academy',
            'school_code' => 'GHA-2026',
            'currency_code' => 'USD',
            'currency_symbol' => '$',
            'decimal_precision' => 2,
        ]);
    }
}
