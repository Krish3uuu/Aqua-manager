<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentAllocation extends Model
{
    protected $fillable = ['payment_id', 'allocatable_type', 'allocatable_id', 'amount'];

    protected $casts = [
        'amount' => 'decimal:2',
    ];
}
