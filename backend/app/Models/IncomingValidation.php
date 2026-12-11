<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IncomingValidation extends Model
{
    protected $fillable = [
        'incoming_good_id',
        'validated_by',
        'validation_status',
        'quantity_accepted',
        'quantity_rejected',
        'notes',
    ];

    public function incomingGood(): BelongsTo
    {
        return $this->belongsTo(IncomingGood::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}
