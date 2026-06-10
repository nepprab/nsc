<?php

namespace App\Models;

class Team extends BaseModel
{
    protected string $table = 'teams';

    public function byGroup(int $groupId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM `teams` WHERE `group_id` = :group_id ORDER BY `name`');
        $stmt->execute(['group_id' => $groupId]);
        return $stmt->fetchAll();
    }
}
