<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExpenseCategory extends Model
{
    protected $fillable = ['organization_id', 'name', 'classification', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
