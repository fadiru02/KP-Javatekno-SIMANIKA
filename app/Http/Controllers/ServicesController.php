<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Models\User;


class ServicesController extends Controller
{
    public static function register(array $data, User $user): Team
    {
        if ($data['action'] === 'existing') {

            $team = Team::findOrFail($data['team_id']);

        } else {

            $team = Team::create([
                'name' => $data['team_name'],
            ]);
        }

        if (! $team->members()->where('user_id', $user->id)->exists()) {
            $team->members()->attach($user);
        }

        return $team;
    }
}
