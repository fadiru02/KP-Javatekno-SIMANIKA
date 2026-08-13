<?php

namespace App\Filament\Resources\Teams\RelationManagers;

use Filament\Actions\AttachAction;
use Filament\Actions\DetachAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class UsersRelationManager extends RelationManager
{
    protected static string $relationship = 'members';

    protected static ?string $recordTitleAttribute = 'name';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Tambah Member')
                    ->recordTitleAttribute('name')
                    ->preloadRecordSelect()
                    ->recordSelectSearchColumns([
                        'name',
                        'email',
                    ]),
            ])
            ->recordActions([
                DetachAction::make()
                    ->label('Hapus'),
            ]);
    }
}
