<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AuditLogService
{
    public static function log(string $action, string $module, ?int $barangayId = null, ?array $metadata = null): void
    {
        $user = auth()->user();
        $request = request();

        ActivityLog::create([
            'user_id' => $user?->user_id,
            'barangay_id' => $barangayId ?? $user?->barangay_id,
            'action' => $action,
            'module' => $module,
            'ip_address' => $request instanceof Request ? $request->ip() : null,
            'user_agent' => $request instanceof Request ? $request->userAgent() : null,
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }
}
