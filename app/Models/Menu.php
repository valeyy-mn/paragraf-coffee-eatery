<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'menu_type',
        'is_bestseller',
        'name',
        'description',
        'price',
        'image',
        'is_available',
        'option_config',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_bestseller' => 'boolean',
            'option_config' => 'array',
        ];
    }

    // Menu dimiliki oleh satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    // Menu dapat muncul di banyak detail pesanan
    public function orderDetails(): HasMany
    {
        return $this->hasMany(
            OrderDetail::class,
            'menu_id'
        );
    }
}
