<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JarMovement extends Model
{
    protected $fillable = [
        'organization_id', 'customer_id', 'product_id', 'movement_type',
        'quantity', 'movement_date', 'reference_type', 'reference_id',
        'notes', 'created_by',
    ];

    protected $casts = [
        'movement_date' => 'date',
    ];
}
