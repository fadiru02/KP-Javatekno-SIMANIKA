<?php

namespace App\Filament\Resources\Reports\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Utilities\Set;

class ReportForm
{   
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([    
                    Step::make('Pilih Tugas')
                    ->icon('heroicon-m-information-circle')
                    ->description('Pilih tugas yang ingin dilaporkan')
                    ->schema([
                        Select::make('task_id')
                        ->label('Pilih Task yang Tersedia')
                        ->relationship(
                            name: 'task',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query) => $query->assignedToAuthUser()
                        )
                        ->required()
                        ->live()
                        ->searchable()
                        ->preload()
                        ->afterStateUpdated(function ($state, Set $set) {
                            if (blank($state)) {
                                $set('team_id', null);
                                return;
                            }
                            $task = \App\Models\Task::find($state);
                            $userTeamIds = auth()->user()->teams()->pluck('teams.id');
                            $matchedTeamId = $task?->teams()
                                ->whereIn('teams.id', $userTeamIds)
                                ->value('teams.id');

                            $set('team_id', $matchedTeamId);
                        }),

                    Hidden::make('team_id')
                        ->dehydrated(true),

                    Hidden::make('user_id')->default(auth()->id()),
                    ]),

                    Step::make('Isi Laporan')
                    ->icon('heroicon-m-document-text')
                    ->description('Isi laporan aktivitas, kendala, dan langkah selanjutnya')
                    ->schema([
                        Textarea::make('aktivitas')
                                ->helperText('Jelaskan aktivitas yang telah dilakukan terkait tugas ini')
                                ->required(),
                            Textarea::make('kendala')
                                ->helperText('Jelaskan kendala yang dihadapi')
                                ->nullable(),
                            Textarea::make('next_steps')
                                ->helperText('Jelaskan langkah selanjutnya')
                                ->nullable(),
                            DatePicker::make('tanggal')
                                ->label('Tanggal Laporan')
                                ->helperText('Pilih tanggal kapan laporan ini dibuat')
                                ->default(now())
                                ->required(),
                        ]),
            ])->columnSpanFull()
        ]);
    }
}
