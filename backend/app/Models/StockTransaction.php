<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockTransaction extends Model
{
    protected $fillable = [
        'inventory_id',
        'incoming_good_id',
        'outgoing_request_item_id',
        'transaction_type',
        'quantity',
        'stock_before',
        'stock_after',
        'performed_by',
        'transaction_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'transaction_at' => 'datetime',
        ];
    }

    public function inventory(): BelongsTo
    {
        return $this->belongsTo(Inventory::class);
    }

    public function incomingGood(): BelongsTo
    {
        return $this->belongsTo(IncomingGood::class);
    }

    public function outgoingRequestItem(): BelongsTo
    {
        return $this->belongsTo(OutgoingRequestItem::class);
    }

    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }
}
