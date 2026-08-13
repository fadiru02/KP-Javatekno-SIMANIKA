<?php

namespace App\Filament\Users\Resources\TaskSubmissions\Pages;

use App\Filament\Users\Resources\TaskSubmissions\TaskSubmissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTaskSubmissions extends ListRecords
{
    protected static string $resource = TaskSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
