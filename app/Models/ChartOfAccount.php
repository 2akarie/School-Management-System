<?php

namespace App\Models;

use App\Enums\AccountType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChartOfAccount extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
        'sub_category',
        'current_balance',
        'is_system',
        'is_active',
        'description',
    ];

    protected $casts = [
        'type' => AccountType::class,
        'current_balance' => 'decimal:2',
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function journalEntryLines(): HasMany
    {
        return $this->hasMany(JournalEntryLine::class, 'account_id');
    }

    public function generalLedgers(): HasMany
    {
        return $this->hasMany(GeneralLedger::class, 'account_id');
    }
}
