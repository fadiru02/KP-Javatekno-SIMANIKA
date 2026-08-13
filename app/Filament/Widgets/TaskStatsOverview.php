<?php

namespace App\Filament\Widgets;

use App\Models\AcceptTask;
use App\Models\Task;
use App\Models\TaskSubmission;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TaskStatsOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        $openTasks = Task::query()->where('status', 'open')->count();
        $closedTasks = Task::query()->where('status', 'closed')->count();
        $submitted = TaskSubmission::query()->count();
        $graded = AcceptTask::query()->where('status', '!=', 'pending')->count();
        $pendingReview = AcceptTask::query()->where('status', 'pending')->count();
        return [
            Stat::make('Tugas Dibuka', $openTasks)
                ->description('Jumlah tugas yang masih dibuka')
                ->descriptionIcon('heroicon-m-clock')
                ->color('success'),
            Stat::make('Tugas Ditutup', $closedTasks)
                ->description('Jumlah tugas yang sudah ditutup')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('warning'),
            Stat::make('Tugas Dikirim', $submitted)
                ->description('Jumlah tugas yang sudah dikirim')
                ->descriptionIcon('heroicon-m-paper-airplane')
                ->color('info'),
            Stat::make('Tugas Dinilai', $graded)
                ->description("{$pendingReview} menunggu review")
                ->descriptionIcon('heroicon-m-star')
                ->color($pendingReview > 0 ? 'danger' : 'success'),
        ];
    }
}
