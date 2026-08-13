<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\RecentSubmissionsWidget;
use App\Filament\Widgets\ReportCompletenessChart;
use App\Filament\Widgets\TaskStatsOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public function getColumns(): int | array
    {
        return 2;
    }

    public function getWidgets(): array
    {
        return [
            TaskStatsOverview::class,
            RecentSubmissionsWidget::class,
            ReportCompletenessChart::class,
        ];
    }
}