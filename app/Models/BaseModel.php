<?php

namespace App\Models;

use PDO;

abstract class BaseModel
{
    protected PDO $db;
    protected string $table;

    public function __construct()
    {
        $this->db = db();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM `{$this->table}` WHERE `id` = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function all(): array
    {
        $stmt = $this->db->query("SELECT * FROM `{$this->table}` ORDER BY `id` DESC");
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $keys = array_keys($data);
        $fields = implode(',', array_map(fn($key) => "`$key`", $keys));
        $placeholders = implode(',', array_map(fn($key) => ":$key", $keys));

        $stmt = $this->db->prepare("INSERT INTO `{$this->table}` ({$fields}) VALUES ({$placeholders})");
        $stmt->execute($data);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = implode(', ', array_map(fn($key) => "`$key` = :$key", array_keys($data)));
        $data['id'] = $id;
        $stmt = $this->db->prepare("UPDATE `{$this->table}` SET {$fields} WHERE `id` = :id");
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM `{$this->table}` WHERE `id` = :id");
        return $stmt->execute(['id' => $id]);
    }
}
