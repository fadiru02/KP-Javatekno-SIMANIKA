<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Services\TeamRegistrationService;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected array $teamData = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $team = $this->record->teams()->first();

        if ($team) {
            $data['team_action'] = 'existing';
            $data['team_id'] = $team->id;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $rawState = $this->form->getRawState();

        $this->teamData = [
            'action'    => $data['team_action'] ?? $rawState['team_action'] ?? null,
            'team_id'   => $data['team_id']     ?? $rawState['team_id'] ?? null,
            'team_name' => $data['team_name']   ?? $rawState['team_name'] ?? null,
        ];

        unset(
            $data['team_action'],
            $data['team_id'],
            $data['team_name'],
        );

        return $data;
    }

    protected function afterSave(): void
    {
        /** @var User $user */
        $user = $this->record;

        app(TeamRegistrationService::class)->handle(
            $user,
            $this->teamData,
        );
    }
}