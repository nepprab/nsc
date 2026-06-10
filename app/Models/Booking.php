<?php

namespace App\Models;

class Booking extends BaseModel
{
    protected string $table = 'bookings';

    public function findByUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT b.*, s.code AS status_code, s.label AS status_label, p.status AS payment_status, p.payment_reference, p.amount FROM `bookings` b JOIN `booking_statuses` s ON b.status_id = s.id LEFT JOIN `payments` p ON b.payment_id = p.id WHERE b.user_id = :user_id ORDER BY b.created_at DESC');
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function findWithRelations(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT b.*, s.code AS status_code, s.label AS status_label, p.status AS payment_status, p.payment_reference, p.amount, c.name AS court_name, t.start_time, t.end_time FROM `bookings` b JOIN `booking_statuses` s ON b.status_id = s.id LEFT JOIN `payments` p ON b.payment_id = p.id JOIN `courts` c ON b.court_id = c.id JOIN `time_slots` t ON b.time_slot_id = t.id WHERE b.id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }
}
