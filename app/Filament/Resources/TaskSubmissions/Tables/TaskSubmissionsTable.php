<?php

namespace App\Filament\Resources\TaskSubmissions\Tables;

use App\Models\TaskSubmission;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TaskSubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('task.name')
                    ->label('Nama Tugas')
                    ->description(fn(TaskSubmission $record): string => "Deadline: " . $record->task->tenggat_waktu->format('d/m/Y'))
                    ->searchable()
                    ->sortable()
                    ->placeholder('Task tidak terhubung'),

                TextColumn::make('user.name')
                    ->label('Nama Pengirim')
                    ->searchable(),

                TextColumn::make('submission_status')
                    ->label('Status Submit')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Tepat Waktu' => 'success',
                        'Terlambat' => 'danger',
                        '-' => 'gray',
                    })
                    ->sortable()
                    ->placeholder('Belum Submit'),

                // Menampilkan Status Waktu
                TextColumn::make('submitted_at')
                    ->label('Waktu Submit')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('acceptTask.status')
                    ->label('Status Penilaian')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'gray',
                        'approved' => 'success',
                        'rejected' => 'danger',
                    })
                    ->sortable()
                    ->placeholder('Belum Dinilai'),
            ])->modifyQueryUsing(
                fn(Builder $query) => auth()->user()->hasRole('super_admin')
                    ? $query
                    : $query->where('user_id', auth()->id())
            )

            ->filters([
                SelectFilter::make('task_id')
                    ->label('Filter per Task')
                    ->relationship('task', 'name')
            ])
            ->recordActions([
                Action::make('berikan_nilai')
                    ->label('Approval')
                    ->icon('heroicon-m-check-badge')
                    ->color('success')
                    ->visible(fn(): bool => auth()->user()->hasRole('super_admin'))  // Hanya tampil jika belum dinilai atau ditolak 
                    // Form popup untuk mengisi nilai
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Section::make('Approval')
                                    ->schema([
                                        TextInput::make('score')
                                            ->label('Skor (0-100)')
                                            ->helperText('skor bisa kosong jika tidak ingin memberikan nilai')
                                            ->numeric(),
                                        Select::make('status')
                                            ->label('Status')
                                            ->options([
                                                'pending' => 'Pending',
                                                'approved' => 'Approved',
                                                'rejected' => 'Rejected',
                                            ])
                                            ->default('pending'),
                                    ]),
                                Section::make('Catatan')
                                    ->schema([
                                        Textarea::make('note')
                                            ->label('Catatan')
                                            ->helperText('Catatan tambahan untuk pengirim tugas'),
                                    ]),
                            ])
                    ])
                    ->action(function (TaskSubmission $record, array $data) {
                        // Simpan ke tabel accept_tasks
                        $record->acceptTask()->updateOrCreate(
                            ['task_submission_id' => $record->id],
                            [
                                'accepted_by' => auth()->id(),
                                'status' => $data['status'],
                                'score' => $data['score'],
                                'note' => $data['note'],
                            ]
                        );
                    }),
                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
                ->label('Actions')
                ->tooltip('Actions')
                ->button()
                ->icon('heroicon-m-ellipsis-vertical')
                ->size(Size::Small)
            ])
            ->recordUrl(null)
            ->recordAction(ViewAction::class)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
