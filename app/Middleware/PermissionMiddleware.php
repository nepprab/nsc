<?php

namespace App\Middleware;

use App\Services\PermissionService;

class PermissionMiddleware
{
    private string $permission;

    public function __construct(string $permission)
    {
        $this->permission = $permission;
    }

    public function handle(): void
    {
        if (empty($_SESSION[config('auth')['session_admin']])) {
            abort('Admin authentication required.', 401);
        }

        $adminId = (int)$_SESSION[config('auth')['session_admin']];
        $permissionService = new PermissionService();
        if (!$permissionService->adminHasPermission($adminId, $this->permission)) {
            abort('Forbidden: missing permission ' . $this->permission, 403);
        }
    }
}
