<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payroll extends Model
{
    protected $fillable = [
        'payroll_number',
        'month',
        'year',
        'employee_id',
        'basic_salary',
        'total_allowances',
        'total_deductions',
        'advance_deducted',
        'net_salary',
        'paid_amount',
        'remaining_amount',
        'status',
        'payment_date',
        'journal_entry_id',
    ];

    protected $casts = [
        'basic_salary'      => 'decimal:2',
        'total_allowances'  => 'decimal:2',
        'total_deductions'  => 'decimal:2',
        'advance_deducted'  => 'decimal:2',
        'net_salary'        => 'decimal:2',
        'paid_amount'       => 'decimal:2',
        'remaining_amount'  => 'decimal:2',
        'payment_date'      => 'date',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function journalEntry(): BelongsTo
    {
        return $this->belongsTo(JournalEntry::class);
    }
}
