<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxRate extends Model
{
    protected $fillable = [
        'organization_id', 'name', 'rate', 'cgst_rate', 'sgst_rate', 'igst_rate',
        'is_exempt', 'is_active',
    ];

    protected $casts = [
        'rate' => 'decimal:2',
        'cgst_rate' => 'decimal:2',
        'sgst_rate' => 'decimal:2',
        'igst_rate' => 'decimal:2',
        'is_exempt' => 'boolean',
        'is_active' => 'boolean',
    ];
}
