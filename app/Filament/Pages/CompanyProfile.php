<?php

namespace App\Filament\Pages;

use App\Models\Company;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;

class CompanyProfile extends Page
{
    use HasPageShield;
    
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office';

    protected static string | \UnitEnum | null $navigationGroup = 'General';

    protected string $view = 'filament.pages.company-profile';

    public ?array $data = [
        'logo' => null,
    ];

    public Company $company;

    public function mount(): void
    {
        $this->company = Company::firstOrCreate(
            ['id' => 1],
            [
                'name' => '',
                'email' => '',
                'address' => '',
                'phone' => '',
                'website' => '',
            ]
        );

        // biarkan schema/form yang meng-hydrate state, termasuk logo dari media
        $this->profileForm->fill([
            'name'    => $this->company->name,
            'email'   => $this->company->email,
            'address' => $this->company->address,
            'phone'   => $this->company->phone,
            'website' => $this->company->website,
        ]);
    }

    public function profileForm(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->model($this->company)
            ->components([
                SpatieMediaLibraryFileUpload::make('logo')
                    ->collection('logo')
                    ->required()
                    ->image(),

                TextInput::make('name')
                    ->live()
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->live(),

                TextInput::make('phone')
                    ->live(),

                TextInput::make('website')
                    ->url()
                    ->live(),

                Textarea::make('address')
                    ->live(),
            ]);
    }

    public function save(): void
    {
        $data = $this->data;
        unset($data['logo']);

        $this->company->update($data);
        $this->profileForm->saveRelationships();

        $this->company = $this->company->fresh(['media']);

        // refresh state logo agar preview terbaru langsung tampil
        $this->profileForm->fill([
            ...$this->data,
            'logo' => null, // biarkan component re-fetch dari media
        ]);

        Notification::make()
            ->success()
            ->title('Company profile updated')
            ->send();
    }
}