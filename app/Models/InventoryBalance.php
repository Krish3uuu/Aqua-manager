<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryBalance extends Model
{
    protected $fillable = [
        'organization_id', 'product_id', 'warehouse_id',
        'quantity_on_hand', 'reserved_quantity', 'damaged_quantity',
        'weighted_avg_cost', 'total_value',
    ];

    protected $casts = [
        'quantity_on_hand' => 'decimal:4',
        'reserved_quantity' => 'decimal:4',
        'damaged_quantity' => 'decimal:4',
        'weighted_avg_cost' => 'decimal:4',
        'total_value' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }
}
