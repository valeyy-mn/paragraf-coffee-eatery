<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CafeTable extends Model
{
    protected $fillable = [
        'table_number',
        'qr_token',
        'status',
        'occupancy_status',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'table_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
