<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Team;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class UserForm
{
    protected static function isPanelUser(Get $get, $record): bool
    {
        // 1. Cek dari database jika sedang mode Edit
        if ($record !== null) {
            if (method_exists($record, 'hasRole') && $record->hasRole('panel_user')) {
                return true;
            }
            if (isset($record->user) && $record->user->hasRole('panel_user')) {
                return true;
            }
        }

        // 2. Cek dari state form interaktif
        $selectedRoleIds = $get('roles') ?? $get('../roles') ?? [];

        if (empty($selectedRoleIds)) {
            return false;
        }

        $panelUserRoleId = Role::where('name', 'panel_user')->value('id');

        return $panelUserRoleId !== null && in_array($panelUserRoleId, (array) $selectedRoleIds);
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Authentication')
                    ->schema([
                        Tabs::make('User Details')
                            ->tabs([
                                Tab::make('Authentication')
                                    ->inlineLabel()
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nama Lengkap')
                                            ->required(),

                                        TextInput::make('email')
                                            ->email()
                                            ->required(),

                                        TextInput::make('password')
                                            ->password()
                                            ->helperText(fn ($record) => $record ? 'Kosongkan jika tidak ingin mengubah password' : null)
                                            ->dehydrated(fn ($state) => filled($state))
                                            ->required(fn ($record) => $record === null),
                                        Select::make('roles')
                                            ->multiple()
                                            ->relationship('roles', 'name')
                                            ->preload()
                                            ->searchable()
                                            ->live(),

                                        Section::make('Team Management')
                                            ->schema([
                                                Placeholder::make('current_teams')
                                                    ->label('Team Saat Ini')
                                                    ->badge()
                                                    ->content(fn($record) => $record?->teams?->pluck('name')->join(', ') ?? 'Belum memiliki team')
                                                    ->visible(fn($record) => $record?->teams?->isNotEmpty()),

                                                Radio::make('team_action')
                                                    ->label('Pilih Opsi')
                                                    ->options([
                                                        'existing' => 'Pilih Team yang Sudah Ada',
                                                        'new' => 'Buat Team Baru',
                                                    ])
                                                    ->default('existing')
                                                    ->live(),

                                                Select::make('team_id')
                                                    ->label('Pilih Team')
                                                    ->multiple()
                                                    ->options(Team::pluck('name', 'id'))
                                                    ->searchable()
                                                    ->default(fn($record) => $record?->teams?->first()?->id)
                                                    ->required(fn(Get $get) => $get('team_action') === 'existing')
                                                    ->visible(fn(Get $get) => $get('team_action') === 'existing'),

                                                TextInput::make('team_name')
                                                    ->label('Nama Team Baru')
                                                    ->unique(
                                                        table: Team::class,
                                                        column: 'name',
                                                        ignoreRecord: false,
                                                    )
                                                    ->required(fn(Get $get) => $get('team_action') === 'new')
                                                    ->visible(fn(Get $get) => $get('team_action') === 'new'),
                                            ]),
                                    ]),

                                Tab::make('Approval')
                                    ->schema([
                                        Select::make('status')
                                            ->options([
                                                'pending' => 'Pending',
                                                'approved' => 'Approved',
                                                'rejected' => 'Rejected',
                                            ])
                                            ->default('pending'),

                                        TextInput::make('approved_by')
                                            ->label('Approved By')
                                            ->formatStateUsing(fn($state, $record) => $record?->approver?->name ?? '-')
                                            ->disabled()
                                            ->dehydrated(false),

                                        DateTimePicker::make('approved_at')
                                            ->label('Approved At')
                                            ->disabled()
                                            ->dehydrated(false),
                                    ])
                            ])
                    ])->columnSpanFull(),

                Section::make('Detail User')
                    ->relationship('detailUser')
                    ->schema([
                        Tabs::make('Detail User Tabs')
                            ->tabs([
                                Tab::make('Informasi Pribadi')
                                    ->schema([
                                        TextInput::make('position')
                                            ->label('Posisi'),
                                        TextInput::make('phone')
                                            ->label('Nomor Telepon'),
                                        TextInput::make('address')
                                            ->label('Alamat'),
                                    ]),

                                Tab::make('Pendidikan')
                                    ->schema([
                                        TextInput::make('pendidikan')
                                            ->label('Jenjang Pendidikan'),
                                        TextInput::make('institusi')
                                            ->label('Nama Universitas/Sekolah'),
                                        TextInput::make('semester')
                                            ->label('Semester'),
                                    ])
                                    // FIX VISIBILITY BUG
                                    ->visible(fn(Get $get, $record) => self::isPanelUser($get, $record)),

                                Tab::make('Preferensi Magang')
                                    ->schema([
                                        Select::make('preferensi_kerja')
                                            ->label('Preferensi Kerja')
                                            ->options([
                                                'WFH' => 'WFH',
                                                'WFO' => 'WFO',
                                                'keduanya' => 'Keduanya',
                                            ])
                                            ->placeholder('Pilih Preferensi Kerja'),
                                        DatePicker::make('start_date'),
                                        DatePicker::make('end_date'),
                                        SpatieMediaLibraryFileUpload::make('cv')
                                            ->label('CV / Dokumen Pendukung')
                                            ->collection('cv')
                                            ->disk('public')
                                            ->visibility('public')
                                            ->acceptedFileTypes([
                                                'application/pdf',
                                                'application/msword',
                                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                                'application/zip',
                                            ])
                                            ->maxSize(2048)
                                            ->helperText('Unggah file PDF, DOC, DOCX, atau ZIP. Maksimal 2MB.')
                                            ->downloadable()
                                            ->openable(),
                                    ])
                                    // FIX VISIBILITY BUG
                                    ->visible(fn(Get $get, $record) => self::isPanelUser($get, $record)),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}