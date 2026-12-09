<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionWastage extends Model
{
    protected $fillable = ['production_batch_id', 'product_id', 'quantity', 'wastage_type', 'cost_value', 'reason'];

    protected $casts = [
        'quantity' => 'decimal:4',
        'cost_value' => 'decimal:2',
    ];
}
