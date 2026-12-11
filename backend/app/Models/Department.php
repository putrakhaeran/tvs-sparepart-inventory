<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    protected $fillable = [
        'department_code',
        'name',
        'description',
    ];

    public function outgoingRequests(): HasMany
    {
        return $this->hasMany(OutgoingRequest::class);
    }
}
