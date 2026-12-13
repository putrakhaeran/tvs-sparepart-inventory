<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Motorcycle extends Model
{
    protected $fillable = [
        'motorcycle_code',
        'brand',
        'model',
        'description',
    ];

    public function spareparts(): BelongsToMany
    {
        return $this->belongsToMany(
            Sparepart::class,
            'sparepart_motorcycle'
        )->withTimestamps();
    }
}
