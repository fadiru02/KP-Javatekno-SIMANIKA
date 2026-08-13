<?php

namespace App\Actions;

use App\Services\DailyTaskExportService;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportDailyTaskPdf
{
    public function handle(array $data)
    {
        $submissions = app(DailyTaskExportService::class)
            ->handle($data);

        $pdf = Pdf::loadView('pdf.daily-task', [
            'submissions' => $submissions,
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'daily-task.pdf'
        );
    }
}