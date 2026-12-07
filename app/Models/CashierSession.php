<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashierSession extends Model
{
    protected $fillable = [
        'user_id', 'opening_cash', 'opened_at', 'closing_cash',
        'expected_cash', 'cash_difference', 'closing_qris_actual',
        'closing_edc_actual', 'qris_difference', 'edc_difference',
        'closed_at', 'status', 'opening_notes', 'closing_notes',
    ];

    protected function casts(): array
    {
        return [
            'opening_cash' => 'decimal:2',
            'closing_cash' => 'decimal:2',
            'expected_cash' => 'decimal:2',
            'cash_difference' => 'decimal:2',
            'closing_qris_actual' => 'decimal:2',
            'closing_edc_actual' => 'decimal:2',
            'qris_difference' => 'decimal:2',
            'edc_difference' => 'decimal:2',
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cashTransactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
