<?php

namespace App\Models;

class Admin extends BaseModel
{
    protected string $table = 'admins';

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM `admins` WHERE `email` = :email AND `is_active` = 1 LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public function withRole(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT a.*, r.name as role_name, r.description as role_description FROM `admins` a JOIN `roles` r ON a.role_id = r.id WHERE a.id = :id LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function getPermissions(int $id): array
    {
        $stmt = $this->db->prepare(
            'SELECT p.name FROM `permissions` p
            JOIN `role_permissions` rp ON p.id = rp.permission_id
            JOIN `admins` a ON a.role_id = rp.role_id
            WHERE a.id = :id'
        );
        $stmt->execute(['id' => $id]);
        return array_column($stmt->fetchAll(), 'name');
    }
}
