<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Role;

class AdminService
{
    public function listAdmins(): array
    {
        return (new Admin())->all();
    }

    public function createAdmin(string $name, string $email, string $password, int $roleId): int
    {
        $config = config('auth');
        $hashed = password_hash($password, $config['password_algo'], $config['password_options']);
        return (new Admin())->create([
            'name' => $name,
            'email' => $email,
            'password' => $hashed,
            'role_id' => $roleId,
        ]);
    }

    public function updateAdmin(int $id, array $data): bool
    {
        if (isset($data['password'])) {
            $config = config('auth');
            $data['password'] = password_hash($data['password'], $config['password_algo'], $config['password_options']);
        }

        return (new Admin())->update($id, $data);
    }

    public function deleteAdmin(int $id): bool
    {
        return (new Admin())->delete($id);
    }

    public function getRoleOptions(): array
    {
        return (new Role())->all();
    }
}
