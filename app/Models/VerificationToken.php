<?php

namespace App\Models;

use PDO;

class VerificationToken
{
    private PDO $db;

    public function __construct()
    {
        $this->db = db();
    }

    /**
     * Create a new verification token for a user
     */
    public function create(int $userId): string
    {
        // Delete any existing tokens for this user
        $this->deleteByUserId($userId);

        // Generate a unique token
        $token = bin2hex(random_bytes(32));

        // Token expires in 24 hours
        $expiresAt = date('Y-m-d H:i:s', time() + (24 * 60 * 60));

        $stmt = $this->db->prepare(
            'INSERT INTO email_verification_tokens (user_id, token, expires_at) VALUES (?, ?, ?)'
        );
        $stmt->execute([$userId, $token, $expiresAt]);

        return $token;
    }

    /**
     * Find token by value and check if it's valid
     */
    public function findValid(string $token): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM email_verification_tokens WHERE token = ? AND expires_at > NOW()'
        );
        $stmt->execute([$token]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    /**
     * Delete token by ID
     */
    public function deleteById(int $tokenId): void
    {
        $stmt = $this->db->prepare('DELETE FROM email_verification_tokens WHERE id = ?');
        $stmt->execute([$tokenId]);
    }

    /**
     * Delete all tokens for a user
     */
    public function deleteByUserId(int $userId): void
    {
        $stmt = $this->db->prepare('DELETE FROM email_verification_tokens WHERE user_id = ?');
        $stmt->execute([$userId]);
    }

    /**
     * Delete expired tokens
     */
    public function deleteExpired(): void
    {
        $this->db->query('DELETE FROM email_verification_tokens WHERE expires_at < NOW()');
    }
}
