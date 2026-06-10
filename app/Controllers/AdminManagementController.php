<?php

namespace App\Controllers;

use App\Services\AdminService;
use App\Services\AuditLogService;

class AdminManagementController
{
    public function listAdmins(): void
    {
        $admins = (new AdminService())->listAdmins();
        jsonResponse(['admins' => $admins]);
    }

    public function createAdmin(): void
    {
        $name = input('name');
        $email = input('email');
        $password = input('password');
        $roleId = (int)input('role_id');

        if (!$name || !$email || !$password || $roleId <= 0) {
            abort('name, email, password, and role_id are required.', 422);
        }

        $adminId = (new AdminService())->createAdmin($name, $email, $password, $roleId);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'admin_created', 'admin', $adminId, null, ['name' => $name, 'email' => $email, 'role_id' => $roleId]);
        jsonResponse(['message' => 'Admin created.', 'admin_id' => $adminId]);
    }

    public function updateAdmin(int $id): void
    {
        $data = [];
        if (input('name') !== null) {
            $data['name'] = input('name');
        }
        if (input('email') !== null) {
            $data['email'] = input('email');
        }
        if (input('password') !== null) {
            $data['password'] = input('password');
        }
        if (input('role_id') !== null) {
            $data['role_id'] = (int)input('role_id');
        }
        if (empty($data)) {
            abort('No admin data to update.', 422);
        }

        $adminService = new AdminService();
        $adminService->updateAdmin($id, $data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'admin_updated', 'admin', $id, null, $data);
        jsonResponse(['message' => 'Admin updated.']);
    }

    public function deleteAdmin(int $id): void
    {
        (new AdminService())->deleteAdmin($id);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'admin_deleted', 'admin', $id, null, null);
        jsonResponse(['message' => 'Admin deleted.']);
    }
}
