<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QualityCheck extends Model
{
    protected $fillable = [
        'organization_id', 'production_batch_id', 'test_date',
        'test_type', 'result', 'status', 'verified_by', 'notes',
    ];

    protected $casts = [
        'test_date' => 'date',
    ];
}
