<?php

namespace App\Controllers;

use App\Models\GroupModel;
use App\Models\Season;
use App\Models\Team;
use App\Models\MatchModel;
use App\Services\AuditLogService;
use App\Services\RankingService;

class TeamController
{
    public function listGroups(): void
    {
        $groups = (new GroupModel())->all();
        jsonResponse(['groups' => $groups]);
    }

    public function createGroup(): void
    {
        $name = input('name');
        $description = input('description', '');
        if (!$name) {
            abort('Group name is required.', 422);
        }

        $groupId = (new GroupModel())->create(['name' => $name, 'description' => $description]);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'group_created', 'group', $groupId, null, ['name' => $name]);
        jsonResponse(['message' => 'Group created.', 'group_id' => $groupId]);
    }

    public function updateGroup(int $id): void
    {
        $groupModel = new GroupModel();
        $group = $groupModel->find($id);
        if (!$group) {
            abort('Group not found.', 404);
        }
        $data = [
            'name' => input('name', $group['name']),
            'description' => input('description', $group['description']),
        ];
        $groupModel->update($id, $data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'group_updated', 'group', $id, $group, $data);
        jsonResponse(['message' => 'Group updated.']);
    }

    public function deleteGroup(int $id): void
    {
        $groupModel = new GroupModel();
        $group = $groupModel->find($id);
        if (!$group) {
            abort('Group not found.', 404);
        }
        $groupModel->delete($id);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'group_deleted', 'group', $id, $group, null);
        jsonResponse(['message' => 'Group deleted.']);
    }

    public function listSeasons(): void
    {
        $seasons = (new Season())->all();
        jsonResponse(['seasons' => $seasons]);
    }

    public function createSeason(): void
    {
        $name = input('name');
        $startsAt = input('starts_at');
        $endsAt = input('ends_at');
        $isActive = input('is_active', '1') === '1' ? 1 : 0;

        if (!$name || !$startsAt || !$endsAt) {
            abort('name, starts_at and ends_at are required.', 422);
        }

        $seasonId = (new Season())->create([
            'name' => $name,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'is_active' => $isActive,
        ]);

        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'season_created', 'season', $seasonId, null, ['name' => $name]);
        jsonResponse(['message' => 'Season created.', 'season_id' => $seasonId]);
    }

    public function updateSeason(int $id): void
    {
        $seasonModel = new Season();
        $season = $seasonModel->find($id);
        if (!$season) {
            abort('Season not found.', 404);
        }
        $data = [
            'name' => input('name', $season['name']),
            'starts_at' => input('starts_at', $season['starts_at']),
            'ends_at' => input('ends_at', $season['ends_at']),
            'is_active' => input('is_active', (string)$season['is_active']) === '1' ? 1 : 0,
        ];
        $seasonModel->update($id, $data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'season_updated', 'season', $id, $season, $data);
        jsonResponse(['message' => 'Season updated.']);
    }

    public function deleteSeason(int $id): void
    {
        $seasonModel = new Season();
        $season = $seasonModel->find($id);
        if (!$season) {
            abort('Season not found.', 404);
        }
        $seasonModel->delete($id);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'season_deleted', 'season', $id, $season, null);
        jsonResponse(['message' => 'Season deleted.']);
    }

    public function listTeams(): void
    {
        $groupId = (int)input('group_id', 0);
        $teamModel = new Team();
        $teams = $groupId > 0 ? $teamModel->byGroup($groupId) : $teamModel->all();
        jsonResponse(['teams' => $teams]);
    }

    public function createTeam(): void
    {
        $name = input('name');
        $groupId = (int)input('group_id');
        if (!$name || $groupId <= 0) {
            abort('name and group_id are required.', 422);
        }
        $teamId = (new Team())->create(['group_id' => $groupId, 'name' => $name, 'coach' => input('coach', '')]);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'team_created', 'team', $teamId, null, ['name' => $name, 'group_id' => $groupId]);
        jsonResponse(['message' => 'Team created.', 'team_id' => $teamId]);
    }

    public function updateTeam(int $id): void
    {
        $teamModel = new Team();
        $team = $teamModel->find($id);
        if (!$team) {
            abort('Team not found.', 404);
        }

        $data = [
            'group_id' => (int)input('group_id', $team['group_id']),
            'name' => input('name', $team['name']),
            'coach' => input('coach', $team['coach']),
        ];
        $teamModel->update($id, $data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'team_updated', 'team', $id, $team, $data);
        jsonResponse(['message' => 'Team updated.']);
    }

    public function deleteTeam(int $id): void
    {
        $teamModel = new Team();
        $team = $teamModel->find($id);
        if (!$team) {
            abort('Team not found.', 404);
        }
        $teamModel->delete($id);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'team_deleted', 'team', $id, $team, null);
        jsonResponse(['message' => 'Team deleted.']);
    }

    public function listMatches(): void
    {
        $stmt = db()->query('SELECT m.*, s.name AS season_name, g.name AS group_name, ht.name AS home_team_name, at.name AS away_team_name FROM matches m JOIN seasons s ON m.season_id = s.id JOIN `groups` g ON m.group_id = g.id JOIN teams ht ON m.home_team_id = ht.id JOIN teams at ON m.away_team_id = at.id ORDER BY m.match_date DESC');
        jsonResponse(['matches' => $stmt->fetchAll()]);
    }

    public function createMatch(): void
    {
        $seasonId = (int)input('season_id');
        $groupId = (int)input('group_id');
        $homeTeamId = (int)input('home_team_id');
        $awayTeamId = (int)input('away_team_id');
        $matchDate = input('match_date');

        if ($seasonId <= 0 || $groupId <= 0 || $homeTeamId <= 0 || $awayTeamId <= 0 || !$matchDate) {
            abort('season_id, group_id, home_team_id, away_team_id and match_date are required.', 422);
        }

        $matchId = (new MatchModel())->create([
            'season_id' => $seasonId,
            'group_id' => $groupId,
            'home_team_id' => $homeTeamId,
            'away_team_id' => $awayTeamId,
            'match_date' => $matchDate,
            'status' => 'scheduled',
        ]);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'match_created', 'match', $matchId, null, ['season_id' => $seasonId, 'group_id' => $groupId]);
        jsonResponse(['message' => 'Match created.', 'match_id' => $matchId]);
    }

    public function updateMatch(int $id): void
    {
        $matchModel = new MatchModel();
        $match = $matchModel->find($id);
        if (!$match) {
            abort('Match not found.', 404);
        }

        $data = [
            'season_id' => (int)input('season_id', $match['season_id']),
            'group_id' => (int)input('group_id', $match['group_id']),
            'home_team_id' => (int)input('home_team_id', $match['home_team_id']),
            'away_team_id' => (int)input('away_team_id', $match['away_team_id']),
            'match_date' => input('match_date', $match['match_date']),
            'home_score' => input('home_score', $match['home_score']),
            'away_score' => input('away_score', $match['away_score']),
            'status' => input('status', $match['status']),
        ];

        $matchModel->update($id, $data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'match_updated', 'match', $id, $match, $data);
        jsonResponse(['message' => 'Match updated.']);
    }

    public function deleteMatch(int $id): void
    {
        $matchModel = new MatchModel();
        $match = $matchModel->find($id);
        if (!$match) {
            abort('Match not found.', 404);
        }
        $matchModel->delete($id);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'match_deleted', 'match', $id, $match, null);
        jsonResponse(['message' => 'Match deleted.']);
    }

    public function updateMatchResult(int $id): void
    {
        $matchModel = new MatchModel();
        $match = $matchModel->find($id);
        if (!$match) {
            abort('Match not found.', 404);
        }

        $data = [
            'home_score' => (int)input('home_score', $match['home_score']),
            'away_score' => (int)input('away_score', $match['away_score']),
            'status' => 'completed',
        ];

        $matchModel->update($id, $data);
        (new AuditLogService())->logAdminAction((int)$_SESSION[config('auth')['session_admin']], 'match_result_updated', 'match', $id, $match, $data);
        jsonResponse(['message' => 'Match result updated.']);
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
