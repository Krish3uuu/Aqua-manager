<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JarDepositTransaction extends Model
{
    protected $fillable = [
        'jar_deposit_id', 'transaction_type', 'amount',
        'transaction_date', 'payment_account_id', 'notes', 'created_by',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];
}
