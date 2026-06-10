<?php

namespace App\Models;

class MatchModel extends BaseModel
{
    protected string $table = 'matches';

    public function completedBySeasonAndGroup(int $seasonId, int $groupId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM `matches` WHERE `season_id` = :season_id AND `group_id` = :group_id AND `status` = "completed"'
        );
        $stmt->execute(['season_id' => $seasonId, 'group_id' => $groupId]);
        return $stmt->fetchAll();
    }
}
