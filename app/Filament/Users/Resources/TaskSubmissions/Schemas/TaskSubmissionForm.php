<?php

namespace App\Filament\Users\Resources\TaskSubmissions\Schemas;

use App\Models\Task;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class TaskSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Instruksi Tugas')
                    ->icon('heroicon-m-information-circle')
                    ->description('Pilih task dan baca detail instruksi')
                    ->schema([
                        Select::make('task_id')
                            ->label('Pilih Task yang Tersedia')
                            ->relationship('task', 'name')
                            ->required()
                            ->live() 
                            ->searchable()
                            ->preload(),

                        Placeholder::make('task_info')
                            ->label('')
                            ->content(function ($get) {
                                $taskId = $get('task_id');
                                if (! $taskId) {
                                    return new HtmlString('<div class="p-4 bg-gray-50 rounded-lg text-gray-500 italic">Silakan pilih task di atas untuk melihat detail.</div>');
                                }

                                $task = Task::with('details')->find($taskId);
                                if (! $task) return 'Data tidak ditemukan.';

                                $detailsHtml = $task->details->map(function ($detail) {
                                    $fileLink = $detail->file 
                                        ? "<div class='mt-3'>
                                            <a href='" . asset('storage/' . $detail->file) . "' target='_blank' 
                                               class='text-gray-600 hover:text-blue-600 transition-colors duration-200 text-sm flex items-center gap-1 font-medium'>
                                               Lihat Lampiran
                                            </a>
                                           </div>" 
                                        : "";
                                    
                                    return "
                                        <div class='mb-6 p-4 bg-slate-50 rounded-xl border border-slate-100 shadow-sm'>
                                            <p class='text-xs uppercase tracking-wider text-slate-400 font-bold mb-2'>Deskripsi :</p>
                                            <div class='text-sm text-slate-700 leading-relaxed'>{$detail->deskripsi}</div>
                                            {$fileLink}
                                        </div>";
                                })->implode('');

                                return new HtmlString("
                                    <div class='space-y-6 py-4'>
                                        <div>
                                            <p class='text-sm font-semibold text-gray-500 mb-1'>Tenggat Waktu :</p>
                                            <p class='text-base font-bold text-danger-600 bg-danger-50 inline-block px-3 py-1 rounded-lg border border-danger-100'>
                                                {$task->tenggat_waktu}
                                            </p>
                                        </div>
                                        <div class='border-t border-gray-100 pt-4'>
                                            <p class='text-sm font-semibold text-gray-500 mb-4 text-center'>DAFTAR INSTRUKSI</p>
                                            {$detailsHtml}
                                        </div>
                                    </div>
                                ");
                            }),
                    ]),
                ]),
                
                Hidden::make('user_id')
                    ->default(fn () => auth()->id())
                    ->required(),
                    
               
                Hidden::make('submitted_at')
                    ->default(now())
                    ->required(),

                Section::make('Jawaban Anda')
                ->schema([
                    TextInput::make('user_name')
                    ->label('Pengirim')
                    ->default(fn () => auth()->user()->name)
                    ->disabled() 
                    ->dehydrated(false), 

                    FileUpload::make('file-path') 
                        ->label('File Tugas')
                        ->disk('public')
                        ->directory('submissions'),
                    
                    Textarea::make('catatan')
                        ->label('Catatan Tambahan (Opsional)')
                        ->rows(3),
                ]),
            ]);
    }
}
