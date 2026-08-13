<?php

namespace App\Filament\Resources\Teams\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TeamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               Section::make('Team Details')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Tim')
                            ->markAsRequired(false)
                            ->live(onBlur: true)
                            ->unique(ignoreRecord: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                                        ->required(),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->markAsRequired(false)
                            ->live(onBlur: true)
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->readOnly(),
                    ]),
            ]);
    }
}
