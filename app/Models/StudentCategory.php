<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCategory extends Model
{
    protected $fillable = [
        'name',
        'discount_percentage',
        'fixed_discount_amount',
        'description',
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'fixed_discount_amount' => 'decimal:2',
    ];
}
