<?php

namespace App\Services;

use App\Models\MatchModel;

class RankingService
{
    public function calculateGroupRanking(int $seasonId, int $groupId): array
    {
        $matches = (new MatchModel())->completedBySeasonAndGroup($seasonId, $groupId);
        $stats = [];

        foreach ($matches as $match) {
            $homeId = (int)$match['home_team_id'];
            $awayId = (int)$match['away_team_id'];
            $homeGoals = (int)$match['home_score'];
            $awayGoals = (int)$match['away_score'];

            foreach ([$homeId, $awayId] as $teamId) {
                if (!isset($stats[$teamId])) {
                    $stats[$teamId] = [
                        'played' => 0,
                        'wins' => 0,
                        'draws' => 0,
                        'losses' => 0,
                        'goals_for' => 0,
                        'goals_against' => 0,
                        'points' => 0,
                        'goal_difference' => 0,
                        'team_id' => $teamId,
                    ];
                }
            }

            $stats[$homeId]['played']++;
            $stats[$awayId]['played']++;
            $stats[$homeId]['goals_for'] += $homeGoals;
            $stats[$homeId]['goals_against'] += $awayGoals;
            $stats[$awayId]['goals_for'] += $awayGoals;
            $stats[$awayId]['goals_against'] += $homeGoals;

            if ($homeGoals > $awayGoals) {
                $stats[$homeId]['wins']++;
                $stats[$awayId]['losses']++;
                $stats[$homeId]['points'] += 3;
            } elseif ($homeGoals < $awayGoals) {
                $stats[$awayId]['wins']++;
                $stats[$homeId]['losses']++;
                $stats[$awayId]['points'] += 3;
            } else {
                $stats[$homeId]['draws']++;
                $stats[$awayId]['draws']++;
                $stats[$homeId]['points'] += 1;
                $stats[$awayId]['points'] += 1;
            }
        }

        foreach ($stats as &$teamStats) {
            $teamStats['goal_difference'] = $teamStats['goals_for'] - $teamStats['goals_against'];
        }

        usort($stats, function ($a, $b) {
            if ($a['points'] !== $b['points']) {
                return $b['points'] <=> $a['points'];
            }
            if ($a['goal_difference'] !== $b['goal_difference']) {
                return $b['goal_difference'] <=> $a['goal_difference'];
            }
            return $b['goals_for'] <=> $a['goals_for'];
        });

        return array_values($stats);
    }
}
