<?php
namespace App\Filament\Pages\Tenancy;

use App\Http\Controllers\ServicesController;
use App\Models\Team;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class RegisterTeam extends RegisterTenant
{
    public static function canView(): bool
    {
        return auth()->check() && auth()->user()->hasRole('super_admin');
    }

    public static function getLabel(): string
    {
        return 'Register team';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Radio::make('action')
                    ->label('Pilih Opsi')
                    ->options([
                        'existing' => 'Pilih Team yang Sudah Ada',
                        'new'      => 'Buat Team Baru',
                    ])
                    ->default('existing')
                    ->live()
                    ->required(),

                Select::make('team_id')
                    ->label('Pilih Team')
                    ->options(Team::pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->visible(fn (Get $get) => $get('action') === 'existing'),

                TextInput::make('team_name')
                    ->label('Nama Team Baru')
                    ->unique(Team::class, 'name')
                    ->required()
                    ->visible(fn (Get $get) => $get('action') === 'new'),
            ]);
    }

    protected function handleRegistration(array $data): Team
    {
        return ServicesController::register(
            $data,
            auth()->user(),
        );
    }
}