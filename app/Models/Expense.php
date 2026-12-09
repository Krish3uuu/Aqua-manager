<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'organization_id', 'expense_category_id', 'payment_account_id', 'financial_year_id',
        'expense_number', 'expense_date', 'vendor_name', 'description',
        'amount', 'gst_amount', 'total_amount', 'is_itc_eligible',
        'payment_method', 'payment_status', 'status', 'created_by',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'is_itc_eligible' => 'boolean',
    ];
}
