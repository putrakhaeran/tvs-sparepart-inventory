<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'username', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Permintaan barang masuk yang dibuat oleh user
    public function incomingRequests(): HasMany
    {
        return $this->hasMany(IncomingRequest::class, 'requested_by');
    }

    // Barang masuk yang diterima oleh user
    public function receivedGoods(): HasMany
    {
        return $this->hasMany(IncomingGood::class, 'received_by');
    }

    // Validasi barang yang dilakukan oleh user
    public function incomingValidations(): HasMany
    {
        return $this->hasMany(IncomingValidation::class, 'validated_by');
    }

    // Permintaan barang keluar yang dibuat oleh user
    public function outgoingRequests(): HasMany
    {
        return $this->hasMany(OutgoingRequest::class, 'requested_by');
    }

    // Transaksi stok yang dilakukan oleh user
    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class, 'performed_by');
    }
}
