<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionConsumption extends Model
{
    protected $fillable = [
        'production_batch_id', 'product_id', 'expected_quantity',
        'actual_quantity', 'unit_cost', 'total_cost',
    ];

    protected $casts = [
        'expected_quantity' => 'decimal:4',
        'actual_quantity' => 'decimal:4',
        'unit_cost' => 'decimal:4',
        'total_cost' => 'decimal:2',
    ];
}
