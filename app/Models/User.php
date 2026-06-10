<?php

namespace App\Models;

use PDO;

class User extends BaseModel
{
    protected string $table = 'users';

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM `users` WHERE `email` = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Check if user's email is verified
     */
    public function isEmailVerified(int $userId): bool
    {
        $stmt = $this->db->prepare('SELECT email_verified_at FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user && $user['email_verified_at'] !== null;
    }

    /**
     * Mark email as verified
     */
    public function verifyEmail(int $userId): void
    {
        $stmt = $this->db->prepare('UPDATE users SET email_verified_at = NOW() WHERE id = ?');
        $stmt->execute([$userId]);
    }

    /**
     * Get unverified users (for cleanup)
     */
    public function getUnverified(int $olderThanHours = 48): array
    {
        $threshold = date('Y-m-d H:i:s', time() - ($olderThanHours * 3600));
        $stmt = $this->db->prepare(
            'SELECT id, email FROM users WHERE email_verified_at IS NULL AND created_at < ?'
        );
        $stmt->execute([$threshold]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
