<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    /**
     * Record an action in the system audit log.
     */
    public static function log(
        string $action,
        string $module,
        ?string $recordType = null,
        ?string $recordId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): AuditLog {
        $user = Auth::user();
        $roleName = $user && method_exists($user, 'getRoleNames') ? $user->getRoleNames()->first() : 'User';

        return AuditLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'user_role' => $roleName,
            'action' => $action,
            'module' => $module,
            'record_type' => $recordType,
            'record_id' => (string)$recordId,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}
