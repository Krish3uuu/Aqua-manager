<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionBatch extends Model
{
    protected $fillable = [
        'organization_id', 'product_id', 'bill_of_material_id', 'warehouse_id',
        'batch_number', 'production_date', 'expiry_date', 'planned_quantity',
        'produced_quantity', 'rejected_quantity', 'material_cost', 'labour_cost',
        'overhead_cost', 'total_cost', 'unit_cost', 'status', 'notes',
        'created_by', 'posted_at',
    ];

    protected $casts = [
        'production_date' => 'date',
        'expiry_date' => 'date',
        'posted_at' => 'datetime',
        'planned_quantity' => 'decimal:4',
        'produced_quantity' => 'decimal:4',
        'rejected_quantity' => 'decimal:4',
        'material_cost' => 'decimal:2',
        'labour_cost' => 'decimal:2',
        'overhead_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'unit_cost' => 'decimal:4',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function consumptions(): HasMany
    {
        return $this->hasMany(ProductionConsumption::class);
    }

    public function wastages(): HasMany
    {
        return $this->hasMany(ProductionWastage::class);
    }
}
