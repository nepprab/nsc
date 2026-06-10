<?php

namespace App\Models;

class TimeSlot extends BaseModel
{
    protected string $table = 'time_slots';

    public function findByCourtAndTime(int $courtId, string $startTime, string $endTime): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM `time_slots` WHERE `court_id` = :court_id AND `start_time` = :start_time AND `end_time` = :end_time LIMIT 1'
        );
        $stmt->execute(['court_id' => $courtId, 'start_time' => $startTime, 'end_time' => $endTime]);
        return $stmt->fetch() ?: null;
    }
}
