<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Services\TeamRegistrationService;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected array $teamData = [];

    protected function mutateFormDataBeforeCreate(array $data): array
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
    protected function afterCreate(): void
    {
        app(TeamRegistrationService::class)->handle(
            $this->record,
            $this->teamData,
        );
    }
}