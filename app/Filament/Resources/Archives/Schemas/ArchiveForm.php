<?php

namespace App\Filament\Resources\Archives\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ArchiveForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('file_path')
                    ->required(),
                TextInput::make('file_type'),
                TextInput::make('file_size')
                    ->numeric(),
                TextInput::make('archivable_type')
                    ->required(),
                TextInput::make('archivable_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
