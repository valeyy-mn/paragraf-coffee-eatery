<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashTransaction extends Model
{
    protected $fillable = [
        'cashier_session_id', 'user_id', 'type', 'category',
        'description', 'amount', 'payment_type', 'proof_path',
    ];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2'];
    }

    public function cashierSession(): BelongsTo
    {
        return $this->belongsTo(CashierSession::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
