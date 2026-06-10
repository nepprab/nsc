<?php

namespace App\Models;

class Payment extends BaseModel
{
    protected string $table = 'payments';

    public function findByBooking(int $bookingId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM `payments` WHERE `booking_id` = :booking_id LIMIT 1');
        $stmt->execute(['booking_id' => $bookingId]);
        return $stmt->fetch() ?: null;
    }
}
