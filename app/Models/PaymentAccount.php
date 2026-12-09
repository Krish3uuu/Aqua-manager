<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAccount extends Model
{
    protected $fillable = [
        'organization_id', 'name', 'account_type', 'account_number',
        'ifsc_code', 'upi_id', 'opening_balance', 'is_default', 'is_active',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'is_default' => 'boolean',
        'is_active' => 'boolean',
    ];
}
