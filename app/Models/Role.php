<?php

namespace App\Models;

class Role extends BaseModel
{
    protected string $table = 'roles';

    public function permissions(int $roleId): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.* FROM `permissions` p JOIN `role_permissions` rp ON p.id = rp.permission_id WHERE rp.role_id = :role_id'
        );
        $stmt->execute(['role_id' => $roleId]);
        return $stmt->fetchAll();
    }
}
