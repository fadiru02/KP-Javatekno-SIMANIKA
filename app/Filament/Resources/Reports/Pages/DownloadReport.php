<?php

namespace App\Filament\Resources\Reports\Pages;

use App\Filament\Resources\Reports\ReportResource;
use App\Models\Company;
use App\Models\Report;
use App\Models\Task;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;


class DownloadReport extends Page implements HasForms
{
    use InteractsWithForms;
    protected static string $resource = ReportResource::class;
    protected string $view = 'filament.resources.reports.pages.download-report';

    public ?array $data = [];

    public Company $company;

public function mount(): void
{
    $this->company = Company::first();

    $this->company->load('media');

    $this->form->fill([
        'logo' => $this->company->getFirstMediaUrl('logo'),
        'name' => $this->company->name,
        'task_id' => null,
        'periode' => 'bulan_ini',
        'tanggal' => now()->toDateString(),
    ]);
}

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Select::make('task_id')
                    ->label('Pilih Tugas / Task')
                    ->options(Task::pluck('name', 'id'))
                    ->searchable()
                    ->placeholder('Semua Task')
                    ->live(),

                Select::make('periode')
                    ->label('Periode Waktu')
                    ->options([
                        'hari_ini' => 'Hari Ini',
                        'bulan_ini' => 'Bulan Ini',
                        'tahun_ini' => 'Tahun Ini',
                        'pilih_tanggal' => 'Pilih Tanggal Spesifik...',
                    ])
                    ->selectablePlaceholder(false)
                    ->live(),
                    DatePicker::make('tanggal')
                    ->label('Tanggal Spesifik')
                    ->placeholder('Pilih Tanggal')
                    ->live()
                    ->visible(fn(Get $get) => $get('periode') === 'pilih_tanggal'),
            ])
            ->statePath('data');
    }
    public function getPreviewReportsProperty()
    {
        $query = Report::with(['user', 'task', 'team'])->latest();
        $filterData = $this->form->getState();

        if (!empty($filterData['task_id'])) {
            $query->where('task_id', $filterData['task_id']);
        }

        if (!empty($filterData['periode'])) {
            switch ($filterData['periode']) {
                case 'hari_ini':
                    $query->whereDate('tanggal', now()->toDateString());
                    break;
                case 'bulan_ini':
                    $query->whereMonth('tanggal', now()->month)->whereYear('tanggal', now()->year);
                    break;
                case 'tahun_ini':
                    $query->whereYear('tanggal', now()->year);
                    break;
                case 'pilih_tanggal':
                    if (!empty($filterData['tanggal'])) {
                        $query->whereDate('tanggal', $filterData['tanggal']);
                    }
                    break;
                case 'semua':
                default:
                    break;
            }
        }

        return $query->get();
    }
}
