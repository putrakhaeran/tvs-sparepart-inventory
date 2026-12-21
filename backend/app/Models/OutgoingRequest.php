<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OutgoingRequest extends Model
{
    protected $fillable = [
        'request_code',
        'department_id',
        'requested_by',
        'status',
        'notes',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OutgoingRequestItem::class);
    }

    public function validation(): HasOne
    {
        return $this->hasOne(OutgoingValidation::class);
    }
}