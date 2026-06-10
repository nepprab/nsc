<?php

namespace App\Models;

class RankingCache extends BaseModel
{
    protected string $table = 'ranking_caches';

    public function updateForTeam(int $seasonId, int $groupId, int $teamId, array $stats): int
    {
        $existing = $this->db->prepare('SELECT id FROM `ranking_caches` WHERE season_id = :season_id AND group_id = :group_id AND team_id = :team_id');
        $existing->execute(['season_id' => $seasonId, 'group_id' => $groupId, 'team_id' => $teamId]);
        $row = $existing->fetch();

        if ($row) {
            $this->update((int)$row['id'], array_merge($stats, ['season_id' => $seasonId, 'group_id' => $groupId, 'team_id' => $teamId]));
            return (int)$row['id'];
        }

        return $this->create(array_merge($stats, [
            'season_id' => $seasonId,
            'group_id' => $groupId,
            'team_id' => $teamId,
        ]));
    }
}
