<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OutgoingRequestItem extends Model
{
    protected $fillable = [
        'outgoing_request_id',
        'sparepart_id',
        'quantity_requested',
        'quantity_approved',
        'quantity_issued',
        'notes',
    ];

    public function outgoingRequest(): BelongsTo
    {
        return $this->belongsTo(OutgoingRequest::class);
    }

    public function sparepart(): BelongsTo
    {
        return $this->belongsTo(Sparepart::class);
    }

    public function stockTransactions(): HasMany
    {
        return $this->hasMany(StockTransaction::class);
    }
}
