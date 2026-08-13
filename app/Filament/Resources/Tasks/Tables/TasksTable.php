<?php

namespace App\Filament\Resources\Tasks\Tables;

use App\Models\Task;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('slug')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('tenggat_waktu')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('users.name')
                    ->label('Assigned To Users')
                    ->separator(',')
                    ->placeholder('-'),
                TextColumn::make('teams.name')
                    ->label('Teams')
                    ->badge()
                    ->separator(',')
                    ->placeholder('-'),
                TextColumn::make('author.name')
                    ->label('Created By')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open' => 'success',
                        'closed' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'open' => 'Open',
                        'closed' => 'Closed',
                    ]),
            ])
            ->recordActions([
                Action::make('close')
                    ->label('Tutup Task')
                    ->icon('heroicon-m-lock-closed')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription('Task yang ditutup masih bisa menerima submission/laporan, tapi akan tercatat sebagai terlambat.')
                    ->visible(fn (Task $record) => $record->status === 'open')
                    ->action(fn (Task $record) => $record->update(['status' => 'closed'])),

                Action::make('reopen')
                    ->label('Buka Kembali')
                    ->icon('heroicon-m-lock-open')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Task $record) => $record->status === 'closed')
                    ->action(fn (Task $record) => $record->update(['status' => 'open'])),
                    
                ActionGroup::make([
                    EditAction::make('edit')
                        ->color('info')
                        ->icon(Heroicon::PencilSquare)
                        ->hiddenLabel(),
                    DeleteAction::make('delete')
                        ->color('danger')
                        ->icon(Heroicon::Trash)
                        ->hiddenLabel(),
            ])
                ->buttonGroup(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    BulkAction::make('closeSelected')
                        ->label('Tutup Task Terpilih')
                        ->icon('heroicon-m-lock-closed')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['status' => 'closed'])),
                    BulkAction::make('reopenSelected')
                        ->label('Buka Kembali Task Terpilih')
                        ->icon('heroicon-m-lock-open')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['status' => 'open'])),
                ]),
            ]);
    }
}
