<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'organization_id', 'payment_account_id', 'financial_year_id',
        'payment_number', 'payment_type', 'party_type', 'party_id',
        'payment_date', 'payment_method', 'amount', 'allocated_amount',
        'unallocated_amount', 'reference_number', 'status', 'notes', 'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        'allocated_amount' => 'decimal:2',
        'unallocated_amount' => 'decimal:2',
    ];

    public function allocations(): HasMany
    {
        return $this->hasMany(PaymentAllocation::class);
    }
}
