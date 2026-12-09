<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    protected $fillable = [
        'organization_id', 'file_name', 'file_path', 'file_size',
        'status', 'error_message', 'created_by',
    ];
}
