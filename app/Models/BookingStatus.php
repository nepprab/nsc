<?php

namespace App\Models;

class BookingStatus extends BaseModel
{
    protected string $table = 'booking_statuses';

    public function findByCode(string $code): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM `booking_statuses` WHERE `code` = :code LIMIT 1');
        $stmt->execute(['code' => $code]);
        return $stmt->fetch() ?: null;
    }
}
