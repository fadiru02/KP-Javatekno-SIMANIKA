<?php

namespace App\Filament\Resources\Tasks\RelationManagers;

use App\Filament\Resources\TaskSubmissions\TaskSubmissionResource;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class TaskSubmissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'submissions';

    protected static ?string $relatedResource = TaskSubmissionResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                //
            ]);
    }
}
