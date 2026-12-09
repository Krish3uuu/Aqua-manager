<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JarDeposit extends Model
{
    protected $fillable = ['organization_id', 'customer_id', 'deposit_balance'];

    protected $casts = [
        'deposit_balance' => 'decimal:2',
    ];
}
