<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sparepart extends Model
{
    protected $fillable = [
        'category_id',
        'part_number',
        'name',
        'description',
        'unit',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(SparepartCategory::class, 'category_id');
    }

    public function suppliers(): BelongsToMany
    {
        return $this->belongsToMany(
            Supplier::class,
            'sparepart_suppliers'
        )->withPivot([
            'supplier_part_number',
            'purchase_price',
        ])->withTimestamps();
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }
}
