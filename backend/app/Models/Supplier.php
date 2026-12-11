<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Supplier extends Model
{
    protected $fillable = [
        'supplier_code',
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'notes',
    ];

    public function spareparts(): BelongsToMany
    {
        return $this->belongsToMany(
            Sparepart::class,
            'sparepart_suppliers'
        )->withPivot([
            'supplier_part_number',
            'purchase_price',
        ])->withTimestamps();
    }
}
