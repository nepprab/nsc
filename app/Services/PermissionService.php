<?php

namespace App\Services;

use App\Models\Admin;

class PermissionService
{
    public function adminHasPermission(int $adminId, string $permissionName): bool
    {
        $admin = (new Admin())->find((int)$adminId);
        if (!$admin || !$admin['is_active']) {
            return false;
        }

        $permissions = (new Admin())->getPermissions($adminId);
        return in_array($permissionName, $permissions, true);
    }
}
