<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OutgoingValidation extends Model
{
    protected $fillable = [
        'outgoing_request_id',
        'validated_by',
        'status',
        'notes',
        'validated_at',
    ];

    public function outgoingRequest(): BelongsTo
    {
        return $this->belongsTo(OutgoingRequest::class);
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }
}