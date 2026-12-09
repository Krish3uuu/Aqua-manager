<?php

namespace App\Services\Backup;

use App\Models\BackupLog;
use Illuminate\Support\Facades\Storage;

class BackupService
{
    public function createDatabaseBackup(?int $organizationId = null, ?int $userId = null): BackupLog
    {
        $fileName = 'backup-'.now()->format('Y-m-d-His').'.json';
        $relativePath = 'private/backups/'.$fileName;

        $payload = json_encode([
            'generated_at' => now()->toIso8601String(),
            'organization_id' => $organizationId,
            'driver' => config('database.default'),
        ], JSON_PRETTY_PRINT);

        Storage::disk('local')->put($relativePath, $payload);
        $size = Storage::disk('local')->size($relativePath);

        return BackupLog::create([
            'organization_id' => $organizationId,
            'file_name' => $fileName,
            'file_path' => $relativePath,
            'file_size' => $size,
            'status' => 'completed',
            'created_by' => $userId,
        ]);
    }
}
