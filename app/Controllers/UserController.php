<?php

namespace App\Controllers;

use App\Models\Court;
use App\Models\TimeSlot;
use App\Models\GroupModel;
use App\Models\Season;
use App\Services\RankingService;

class UserController
{
    public function dashboard(): void
    {
        view('user/dashboard', [
            'pageTitle' => 'Dashboard - NSC',
            'csrfToken' => csrf_token(),
        ]);
    }

    public function listCourts(): void
    {
        $courts = (new Court())->all();
        $slots = (new TimeSlot())->all();
        jsonResponse(['courts' => $courts, 'time_slots' => $slots]);
    }

    public function listTeams(): void
    {
        $groupId = (int)input('group_id', 0);
        $teamModel = new \App\Models\Team();
        if ($groupId > 0) {
            $teams = $teamModel->byGroup($groupId);
        } else {
            $teams = $teamModel->all();
        }

        jsonResponse(['teams' => $teams]);
    }

    public function rankings(): void
    {
        $seasonId = (int)input('season_id');
        $groupId = (int)input('group_id');
        if ($seasonId <= 0 || $groupId <= 0) {
            abort('season_id and group_id are required.', 422);
        }

        $rankings = (new RankingService())->calculateGroupRanking($seasonId, $groupId);
        jsonResponse(['rankings' => $rankings]);
    }
}
