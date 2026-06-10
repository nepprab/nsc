<?php

namespace App\Services;

use App\Models\ActivityLog;

class AuditLogService
{
    protected ActivityLog $log;

    public function __construct()
    {
        $this->log = new ActivityLog();
    }

    public function logAdminAction(int $adminId, string $action, string $entityType, $entityId = null, $oldData = null, $newData = null): int
    {
        return $this->log->log([
            'actor_type' => 'admin',
            'actor_id' => $adminId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId ? (string)$entityId : null,
            'old_data' => $oldData !== null ? json_encode($oldData, JSON_UNESCAPED_UNICODE) : null,
            'new_data' => $newData !== null ? json_encode($newData, JSON_UNESCAPED_UNICODE) : null,
        ]);
    }

    public function logUserAction(int $userId, string $action, string $entityType, $entityId = null, $oldData = null, $newData = null): int
    {
        return $this->log->log([
            'actor_type' => 'user',
            'actor_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId ? (string)$entityId : null,
            'old_data' => $oldData !== null ? json_encode($oldData, JSON_UNESCAPED_UNICODE) : null,
            'new_data' => $newData !== null ? json_encode($newData, JSON_UNESCAPED_UNICODE) : null,
        ]);
    }
}
