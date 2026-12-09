<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillOfMaterialItem extends Model
{
    protected $fillable = ['bill_of_material_id', 'material_product_id', 'unit_id', 'quantity_required'];

    protected $casts = [
        'quantity_required' => 'decimal:4',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'material_product_id');
    }
}
