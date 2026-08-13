<?php

namespace App\Services;

use App\Models\TaskSubmission;

class DailyTaskExportService
{
    public function handle(array $data)
    {
        return TaskSubmission::query()
            ->with([
                'user',
                'team',
                'task',
            ])

            ->when(
                $data['type'] === 'user',
                fn ($q) => $q->where(
                    'user_id',
                    $data['user_id']
                )
            )

            ->when(
                $data['type'] === 'team',
                fn ($q) => $q->where(
                    'team_id',
                    $data['team_id']
                )
            )

            ->latest()
            ->get();
    }
}