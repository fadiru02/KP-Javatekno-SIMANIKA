<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
            Section::make('Task Information')
            ->schema([
                TextInput::make('name')
                    ->label('Nama Task')
                    ->unique(ignoreRecord: true)
                    ->required(),

                DateTimePicker::make('tenggat_waktu')
                    ->label('Tenggat Waktu')
                    ->required()
                    ->native(false),

                Select::make('status')
                    ->label('Status Task')
                    ->options([
                        'open' => 'Open',
                        'closed' => 'Closed',
                    ])
                    ->default('open')
                    ->required(),
            ])
            ->columns(2),

                Hidden::make('created_by')
                    ->default(fn() => auth()->id()),

                Section::make('Assignment')
                    ->schema([
                    Radio::make('action')
                        ->label('Pilih Opsi')
                        ->options([
                            'Users' => 'Assign ke User',
                            'Teams' => 'Assign ke Team',
                        ])
                        ->live()
                        ->dehydrated(false)
                        ->required()
                        ->afterStateHydrated(function (Set $set, $record) {
                            if ($record) {
                                $set('action', $record->teams()->exists() ? 'Teams' : 'Users');
                            }
                        })
                        ->default('Users'),
                    
                    Select::make('users')
                        ->label('Assign ke User')
                        ->relationship('users', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->visible(fn (Get $get) => $get('action') === 'Users')
                        ->dehydrated(fn (Get $get) => $get('action') === 'Users')
                        ->required(fn (Get $get) => $get('action') === 'Users'),

                    Select::make('teams')
                        ->label('Assign ke Team')
                        ->relationship('teams', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->visible(fn (Get $get) => $get('action') === 'Teams')
                        ->dehydrated(fn (Get $get) => $get('action') === 'Teams')
                        ->required(fn (Get $get) => $get('action') === 'Teams'),
                    ])
                    ->columns(1)
                    ->collapsible()
                    ->collapsed(),

                Repeater::make('details')
                    ->label('Detail Task')
                    ->relationship('details')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('task_files')
                            ->label('Upload File')
                            ->collection('task_files')
                            ->disk('public')
                            ->maxSize(10240)
                            ->downloadable()
                            ->openable()
                            ->preserveFilenames()
                            ->acceptedFileTypes([
                                'application/pdf',
                                'image/*',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            ])
                            ->columnspanFull(),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->required()
                            ->rows(3),
                    ])
                    ->addActionLabel('Tambah Deskripsi')
                    ->minItems(1)
                    ->defaultItems(1)
                    ->columnSpanFull(),
            ]);
    }
}
