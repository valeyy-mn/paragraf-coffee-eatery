<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderStatusHistory extends Model
{
    // Migration hanya memiliki created_at, tidak memiliki updated_at.
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'user_id',
        'status',
        'notes',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($history) {
            if (!$history->created_at) {
                $history->created_at = now();
            }
        });
    }

    // Riwayat dimiliki satu pesanan
    public function order(): BelongsTo
    {
        return $this->belongsTo(
            Order::class,
            'order_id'
        );
    }

    // Riwayat dapat dilakukan satu pegawai
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }
}
