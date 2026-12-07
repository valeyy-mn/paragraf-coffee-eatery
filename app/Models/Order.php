<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_id',
        'cashier_id',
        'order_code',
        'tracking_token',
        'checkout_token',
        'customer_name',
        'customer_whatsapp',
        'order_type',
        'subtotal',
        'total',
        'order_status',
        'notes',
    ];
    
    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    // Pesanan dapat berasal dari satu meja
    public function cafeTable(): BelongsTo
    {
        return $this->belongsTo(
            CafeTable::class,
            'table_id'
        );
    }


    public function table(): BelongsTo
    {
        return $this->belongsTo(CafeTable::class, 'table_id');
    }
    
    // Pesanan dapat ditangani satu kasir
    public function cashier(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'cashier_id'
        );
    }

    // Satu pesanan memiliki banyak detail menu
    public function orderDetails(): HasMany
    {
        return $this->hasMany(
            OrderDetail::class,
            'order_id'
        );
    }

    // Satu pesanan dapat memiliki beberapa percobaan pembayaran
    public function payments(): HasMany
    {
        return $this->hasMany(
            Payment::class,
            'order_id'
        );
    }

    // Satu pesanan memiliki banyak riwayat status
    public function statusHistories(): HasMany
    {
        return $this->hasMany(
            OrderStatusHistory::class,
            'order_id'
        );
    }

    // Mengambil pembayaran yang sudah berhasil
    public function paidPayment()
    {
        return $this->hasOne(Payment::class, 'order_id')
                    ->where('payment_status', 'PAID');
    }
}
