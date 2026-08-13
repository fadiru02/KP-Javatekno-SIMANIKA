<?php

namespace App\Filament\Pages;

use App\Models\Report;
use App\Models\Task;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ReportPage extends Page implements HasForms
{
    use InteractsWithForms, HasPageShield;
    
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $title = 'Report History';
    protected static ?string $navigationLabel = 'Report History';
    protected static string | \UnitEnum | null $navigationGroup = 'Report Management';
    protected string $view = 'filament.pages.report-page';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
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
                    ->label('Filter Berdasarkan Task')
                    ->options(Task::pluck('name', 'id'))
                    ->searchable()
                    ->placeholder('Semua Task')
                    ->live(),

                Select::make('periode')
                    ->label('Periode Laporan')
                    ->options([
                        'semua' => 'Semua Waktu',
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
            ->columns(3)
            ->statePath('data');
    }

    public function getReportsProperty()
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
                    $query->whereMonth('tanggal', now()->month)
                        ->whereYear('tanggal', now()->year);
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