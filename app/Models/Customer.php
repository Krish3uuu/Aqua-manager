<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'organization_id', 'name', 'company_name', 'customer_type', 'contact_person',
        'phone', 'email', 'gstin', 'state', 'state_code', 'payment_terms_days',
        'credit_limit', 'opening_outstanding', 'opening_advance', 'notes', 'is_active',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'opening_outstanding' => 'decimal:2',
        'opening_advance' => 'decimal:2',
        'is_active' => 'boolean',
    ];
}
