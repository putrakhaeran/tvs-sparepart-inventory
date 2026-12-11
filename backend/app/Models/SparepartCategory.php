<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SparepartCategory extends Model
{
    protected $fillable = [
        'category_code',
        'name',
        'description',
    ];

    public function spareparts(): HasMany
    {
        return $this->hasMany(Sparepart::class, 'category_id');
    }
}
