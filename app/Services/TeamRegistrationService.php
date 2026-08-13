<?php

namespace App\Services;

use App\Models\Team;
use App\Models\User;

class TeamRegistrationService
{
    public function handle(User $user, array $data): void
    {
        $action = $data['action'] ?? $data['team_action'] ?? null;

        if (! $action) {
            return;
        }

        if ($action === 'existing' && ! empty($data['team_id'])) {

            $teamIds = is_array($data['team_id'])
                ? $data['team_id']
                : [$data['team_id']];

            $user->teams()->sync($teamIds);

            return;
        }

        if ($action === 'new' && ! empty($data['team_name'])) {

            $team = Team::create([
                'name' => $data['team_name'],
                'slug' => str($data['team_name'])->slug()->toString(),
            ]);

            $user->teams()->syncWithoutDetaching([$team->id]);
        }
    }
}