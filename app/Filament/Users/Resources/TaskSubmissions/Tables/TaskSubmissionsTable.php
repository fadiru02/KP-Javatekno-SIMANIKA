<?php

namespace App\Filament\Users\Resources\TaskSubmissions\Tables;

use App\Models\TaskSubmission;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TaskSubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('task.name')
                ->label('Nama Tugas')
                ->description(fn (TaskSubmission $record): string => "Deadline: " . $record->task->tenggat_waktu->format('d/m/Y'))
                ->searchable()
                ->sortable()
                ->placeholder('Task tidak terhubung'),

                TextColumn::make('user.name')
                    ->label('Nama Mahasiswa')
                    ->searchable(),

                // Menampilkan Status Waktu
                TextColumn::make('submitted_at')
                    ->label('Waktu Submit')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('task_id')
                    ->label('Filter per Task')
                    ->relationship('task', 'name')
            ])
            ->recordActions([
                EditAction::make(),
                  Action::make('berikan_nilai')
                    ->label('Nilai Tugas')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->visible(fn (): bool => auth()->user()->hasRole('super_admin'))  // Hanya tampil jika belum dinilai atau ditolak 
                    // Form popup untuk mengisi nilai
                    ->form([
                        TextInput::make('score')
                            ->label('Skor (0-100)')
                            ->numeric()
                            ->required(),
                        Toggle::make('is_accepted')
                            ->label('Terima Tugas')
                            ->default(true),
                        Textarea::make('note')
                            ->label('Catatan/Feedback'),
                    ])
                    ->action(function (TaskSubmission $record, array $data) {
                        // Simpan ke tabel accept_tasks
                        $record->acceptTask()->updateOrCreate(
                            ['task_submission_id' => $record->id],
                            [
                                'accepted_by' => auth()->id(),
                                'is_accepted' => $data['is_accepted'],
                                'score' => $data['score'],
                                'note' => $data['note'],
                            ]
                        );
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
