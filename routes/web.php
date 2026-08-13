<?php

use App\Http\Controllers\ReportPrintController;
use App\Livewire\LandingPage;
use App\Livewire\RegisterForm;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    // Rute khusus untuk cetak halaman polosan
    Route::get('/printreport', [ReportPrintController::class, 'print'])->name('reports.print');
});

Route::get('/javatekno', LandingPage::class)->name('landing-page');

Route::middleware(['guest'])->group(function () {
    Route::get('javatekno/register', RegisterForm::class)->name('javatekno.register');
});

Route::view('/registration-submitted', 'registration-submitted')
       ->name('registration-submitted');