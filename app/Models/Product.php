<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'organization_id', 'category_id', 'unit_id', 'tax_rate_id',
        'name', 'sku', 'barcode', 'product_type', 'description',
        'purchase_price', 'selling_price', 'wholesale_price', 'hsn_code',
        'min_stock_level', 'reorder_level', 'track_batches', 'track_expiry',
        'image_path', 'is_active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:4',
        'selling_price' => 'decimal:4',
        'wholesale_price' => 'decimal:4',
        'min_stock_level' => 'decimal:4',
        'reorder_level' => 'decimal:4',
        'track_batches' => 'boolean',
        'track_expiry' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function taxRate(): BelongsTo
    {
        return $this->belongsTo(TaxRate::class);
    }
}
