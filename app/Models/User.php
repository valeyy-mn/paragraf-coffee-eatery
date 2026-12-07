<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function cashierSessions(): HasMany
    {
        return $this->hasMany(CashierSession::class);
    }

    public function cashTransactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class);
    }

    // Relasi: satu kasir dapat menangani banyak pesanan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'cashier_id');
    }

    // Relasi: satu pegawai dapat memiliki banyak riwayat perubahan status
    public function orderStatusHistories(): HasMany
    {
        return $this->hasMany(
            OrderStatusHistory::class,
            'user_id'
        );
    }
}
