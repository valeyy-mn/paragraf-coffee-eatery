<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    protected $fillable = [
        'order_id',
        'menu_id',
        'menu_name',
        'cup_size',
        'milk_type',
        'extra_espresso',
        'selected_options',
        'quantity',
        'price',
        'subtotal',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'extra_espresso' => 'boolean',
            'selected_options' => 'array',
            'quantity' => 'integer',
            'price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
