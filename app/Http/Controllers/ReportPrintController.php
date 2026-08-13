<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportPrintController extends Controller
{
    public function print(Request $request)
    {
        $query = Report::with([
            'user',
            'task',
            'team',
        ])->latest();

        if ($request->filled('task_id')) {
            $query->where('task_id', $request->task_id);
        }

        if ($request->filled('periode')) {
            switch ($request->periode) {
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
            }
        }

        $reports = $query->get();

        return view('printreport', [
            'reports' => $reports,
            'periode' => $request->get('periode', 'bulan_ini'),
            'company' => Company::first(),
        ]);
    }
}