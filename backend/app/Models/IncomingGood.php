<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IncomingGood extends Model
{
    protected $fillable = [
        'incoming_request_item_id',
        'quantity_received',
        'received_by',
        'received_at',
        'notes',
    ];

    public function incomingRequestItem(): BelongsTo
    {
        return $this->belongsTo(IncomingRequestItem::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function validations(): HasMany
    {
        return $this->hasMany(IncomingValidation::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }
}
