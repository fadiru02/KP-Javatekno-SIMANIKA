<?php

namespace App\Filament\Resources\Reports\Tables;

use App\Models\Report;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('task.name')
                    ->searchable(),
                TextColumn::make('user.name')
                    ->label('Users')
                    ->separator(',')
                    ->placeholder('-'),
                TextColumn::make('team.name')
                    ->label('Teams')
                    ->badge()
                    ->separator(',')
                    ->placeholder('-'),
            ])->query(fn () => auth()->user()->hasRole('super_admin')
                ? Report::query()
                : Report::query()->where('user_id', auth()->id()))
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
