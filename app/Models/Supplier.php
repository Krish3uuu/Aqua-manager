<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'organization_id', 'name', 'company_name', 'contact_person', 'phone',
        'email', 'gstin', 'pan', 'state', 'state_code', 'payment_terms_days',
        'credit_limit', 'opening_balance', 'notes', 'is_active',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'opening_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
