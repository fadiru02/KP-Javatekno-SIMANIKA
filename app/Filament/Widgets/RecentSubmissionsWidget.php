<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use App\Models\TaskSubmission;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersSchema;
use Illuminate\Support\Carbon;

class RecentSubmissionsWidget extends ChartWidget
{
    use HasFiltersSchema;

    protected ?string $heading = 'Chart Pengumpulan Tugas';

    protected int | string | array $columnSpan = 1;

    protected ?string $maxHeight = '300px';

    protected ?string $pollingInterval = '15s';

    /**
     * Skema Filter Kustom menggunakan Trait HasFiltersSchema
     */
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
                    'day'   => '1 Hari (24 Jam)',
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
        // Mengakses nilai filter via $this->filters sesuai dokumentasi Filament v4
        $taskId = $this->filters['task_id'] ?? null;
        $timeFrame = $this->filters['period'] ?? 'week';

        // Generator rentang tanggal & array periode
        [$startDate, $endDate, $dates] = $this->getTimePeriodConfig($timeFrame);

        // Query Utama dengan Eager Loading relasi task (agar hemat query)
        $query = TaskSubmission::with('task')
            ->whereBetween('submitted_at', [$startDate, $endDate]);

        // Filter berdasarkan task_id jika ada tugas spesifik yang dipilih
        if ($taskId) {
            $query->where('task_id', $taskId);
        }

        $submissions = $query->get();

        // Mapping Data per Kategori (Tepat Waktu vs Terlambat)
        $onTimeCounts = [];
        $lateCounts = [];

        foreach ($dates as $dateInfo) {
            // Filter submission yang masuk dalam slot tanggal/jam saat ini
            $periodSubmissions = $submissions->filter(function ($item) use ($dateInfo, $timeFrame) {
                $submittedAt = Carbon::parse($item->submitted_at);

                return match ($timeFrame) {
                    'year'          => $submittedAt->format('Y-m') === $dateInfo['key'],
                    'month', 'week' => $submittedAt->format('Y-m-d') === $dateInfo['key'],
                    'day'           => $submittedAt->format('Y-m-d H') === $dateInfo['key'],
                };
            });

            // Hitung Tepat Waktu: submitted_at <= tenggat_waktu (atau jika tenggat_waktu null)
            $onTime = $periodSubmissions->filter(function ($item) {
                if (! $item->task || ! $item->task->tenggat_waktu) {
                    return true; // Dianggap tepat waktu jika tidak ada tenggat
                }

                return Carbon::parse($item->submitted_at)->lte(Carbon::parse($item->task->tenggat_waktu));
            })->count();

            // Hitung Terlambat: submitted_at > tenggat_waktu
            $late = $periodSubmissions->filter(function ($item) {
                if (! $item->task || ! $item->task->tenggat_waktu) {
                    return false;
                }

                return Carbon::parse($item->submitted_at)->gt(Carbon::parse($item->task->tenggat_waktu));
            })->count();

            $onTimeCounts[] = $onTime;
            $lateCounts[] = $late;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Tepat Waktu',
                    'data' => $onTimeCounts,
                    'borderColor' => '#3b82f6', // Biru
                    'backgroundColor' => 'rgba(59, 130, 246, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Terlambat',
                    'data' => $lateCounts,
                    'borderColor' => '#ef4444', // Merah
                    'backgroundColor' => 'rgba(239, 68, 68, 0.15)',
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

    /**
     * Helper Generator Range Tanggal Dinamis
     */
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

            case 'day':
                $startDate = $now->copy()->subHours(24)->startOfHour();
                $endDate = $now->copy()->endOfHour();

                $current = $startDate->copy();
                while ($current <= $endDate) {
                    $dates[] = [
                        'key' => $current->format('Y-m-d H'),
                        'label' => $current->format('H:00'),
                    ];
                    $current->addHour();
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
                    'ticks' => [
                        'precision' => 0,
                        'stepSize' => 1,
                    ],
                ],
            ],
        ];
    }
}