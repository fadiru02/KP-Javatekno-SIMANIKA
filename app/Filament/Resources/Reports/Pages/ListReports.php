<?php

namespace App\Filament\Resources\Reports\Pages;

use App\Filament\Resources\Reports\ReportResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReports extends ListRecords
{
    protected static string $resource = ReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('goToDownloadReport')
                ->label('Download Report')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->hidden(fn () => auth()->user()->hasRole('panel_user'))
                // Mengarahkan admin ke rute 'download' yang sudah didaftarkan di Resource
                ->url(fn () => ReportResource::getUrl('download')),
        ];
    }
}
