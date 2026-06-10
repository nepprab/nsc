<?php

namespace App\Models;

class Permission extends BaseModel
{
    protected string $table = 'permissions';

    public function findByName(string $name): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM `permissions` WHERE `name` = :name LIMIT 1');
        $stmt->execute(['name' => $name]);
        return $stmt->fetch() ?: null;
    }
}
