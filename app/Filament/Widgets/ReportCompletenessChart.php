<?php

namespace App\Filament\Widgets;

use App\Models\Report;
use App\Models\Task;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersSchema;
use Illuminate\Support\Carbon;

class ReportCompletenessChart extends ChartWidget
{
    use HasFiltersSchema;

    protected ?string $heading = 'Kelengkapan Laporan';

    protected int | string | array $columnSpan = 1;

    protected ?string $maxHeight = '300px';

    protected ?string $pollingInterval = '15s';

    public function filtersSchema(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('task_id')
                ->label('Tugas')
                ->placeholder('Semua Tugas')
                ->options(Task::pluck('name', 'id'))
                ->searchable()
                ->live(),

            Select::make('period')
                ->label('Rentang Waktu')
                ->options([
                    'week'  => '1 Minggu',
                    'month' => '1 Bulan',
                    'year'  => '1 Tahun',
                ])
                ->default('week')
                ->selectablePlaceholder(false)
                ->live(),
        ]);
    }

    protected function getData(): array
    {
        $taskId = $this->filters['task_id'] ?? null;
        $timeFrame = $this->filters['period'] ?? 'week';

        [$startDate, $endDate, $dates] = $this->getTimePeriodConfig($timeFrame);

        $query = Report::query()
            ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()]);

        if ($taskId) {
            $query->where('task_id', $taskId);
        }

        $reports = $query->get();

        $aktivitasData = [];
        $kendalaData = [];
        $nextStepsData = [];

        foreach ($dates as $dateInfo) {
            $periodReports = $reports->filter(function (Report $report) use ($dateInfo, $timeFrame) {
                $tanggal = Carbon::parse($report->tanggal);

                return match ($timeFrame) {
                    'year'  => $tanggal->format('Y-m') === $dateInfo['key'],
                    default => $tanggal->format('Y-m-d') === $dateInfo['key'],
                };
            });

            $total = $periodReports->count();

            $aktivitasData[] = $total > 0
                ? round($periodReports->filter(fn (Report $r) => filled($r->aktivitas))->count() / $total * 100)
                : 0;

            $kendalaData[] = $total > 0
                ? round($periodReports->filter(fn (Report $r) => filled($r->kendala))->count() / $total * 100)
                : 0;

            $nextStepsData[] = $total > 0
                ? round($periodReports->filter(fn (Report $r) => filled($r->next_steps))->count() / $total * 100)
                : 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Aktivitas',
                    'data' => $aktivitasData,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Kendala',
                    'data' => $kendalaData,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Next Steps',
                    'data' => $nextStepsData,
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],
            'labels' => collect($dates)->pluck('label')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    private function getTimePeriodConfig(string $period): array
    {
        $now = Carbon::now();
        $dates = [];

        switch ($period) {
            case 'year':
                $startDate = $now->copy()->subYear()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();

                $current = $startDate->copy();
                while ($current <= $endDate) {
                    $dates[] = [
                        'key' => $current->format('Y-m'),
                        'label' => $current->format('M Y'),
                    ];
                    $current->addMonth();
                }
                break;

            case 'month':
                $startDate = $now->copy()->subDays(30)->startOfDay();
                $endDate = $now->copy()->endOfDay();

                $current = $startDate->copy();
                while ($current <= $endDate) {
                    $dates[] = [
                        'key' => $current->format('Y-m-d'),
                        'label' => $current->format('d M'),
                    ];
                    $current->addDay();
                }
                break;

            case 'week':
            default:
                $startDate = $now->copy()->subDays(6)->startOfDay();
                $endDate = $now->copy()->endOfDay();

                $current = $startDate->copy();
                while ($current <= $endDate) {
                    $dates[] = [
                        'key' => $current->format('Y-m-d'),
                        'label' => $current->format('d M'),
                    ];
                    $current->addDay();
                }
                break;
        }

        return [$startDate, $endDate, $dates];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'min' => 0,
                    'max' => 100,
                    'ticks' => [
                        'stepSize' => 25,
                        'callback' => null, // biarkan default angka; label '%' bisa ditambah via RawJs kalau perlu
                    ],
                ],
            ],
        ];
    }
}