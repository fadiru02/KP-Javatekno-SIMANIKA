<?php

namespace App\Filament\Resources\Archives\Tables;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class ArchivesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Nama Berkas')
                    ->wrap()
                    ->searchable()
                    ->weight('bold'),
                BadgeColumn::make('archivable_type')
                    ->label('Sumber Modul')
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'App\Models\Task', 'App\Models\DetailTask' => 'Task',
                        'App\Models\TaskSubmission' => 'Task Submission',
                        default => class_basename($state),
                    })
                    ->color(fn ($state) => match ($state) {
                        'App\Models\Task', 'App\Models\DetailTask' => 'primary',
                        'App\Models\TaskSubmission' => 'success',
                        default => 'secondary',
                    }),
                TextColumn::make('file_path')
                    ->label('Path File')
                    ->limit(10)
                    ->copyable(),
                TextColumn::make('file_type')
                    ->label('Ekstensi')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('file_size')
                    ->label('Ukuran (Bytes)')
                    ->formatStateUsing(fn ($state) => number_format($state))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Tanggal Arsip')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Tanggal Diubah')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('archivable_type')
                    ->label('Filter Sumber Modul')
                    ->options([
                        'App\Models\Task' => 'Task',
                        'App\Models\TaskSubmission' => 'Task Submission',
                    ]),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('download')
                        ->label('Unduh Berkas')
                        ->action(function ($record) {
                        if (Storage::disk('public')->exists($record->file_path)) {
                                return Storage::disk('public')->download($record->file_path, $record->title);
                            } else {
                                $this->notify('danger', 'File tidak ditemukan di server.');
                            }
                        }),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->using(fn ($records) => $records->each->delete()),
                ]),
            ]);
    }
}
