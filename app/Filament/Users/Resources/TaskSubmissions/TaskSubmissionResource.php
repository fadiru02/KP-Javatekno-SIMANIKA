<?php

namespace App\Filament\Users\Resources\TaskSubmissions;

use App\Filament\Users\Resources\TaskSubmissions\Pages\CreateTaskSubmission;
use App\Filament\Users\Resources\TaskSubmissions\Pages\EditTaskSubmission;
use App\Filament\Users\Resources\TaskSubmissions\Pages\ListTaskSubmissions;
use App\Filament\Users\Resources\TaskSubmissions\Schemas\TaskSubmissionForm;
use App\Filament\Users\Resources\TaskSubmissions\Tables\TaskSubmissionsTable;
use App\Models\TaskSubmission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TaskSubmissionResource extends Resource
{
    protected static ?string $model = TaskSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;


    protected static ?string $recordTitleAttribute = 'TaskSubmission';


    public static function form(Schema $schema): Schema
    {
        return TaskSubmissionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TaskSubmissionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTaskSubmissions::route('/'),
            'create' => CreateTaskSubmission::route('/create'),
            'edit' => EditTaskSubmission::route('/{record}/edit'),
        ];
    }
}
