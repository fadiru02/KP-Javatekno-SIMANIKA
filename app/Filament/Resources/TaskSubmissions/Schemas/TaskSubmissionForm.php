<?php

namespace App\Filament\Resources\TaskSubmissions\Schemas;

use App\Filament\Schemas\Components\TaskInfo;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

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
                            ->relationship(
                                name: 'task',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query) => $query->assignedToAuthUser()
                            )
                            ->required()
                            ->live()
                            ->searchable()
                            ->preload(),
                            TaskInfo::make(),
                        ]),

                    Step::make('Jawaban Anda')
                        ->icon('heroicon-m-document-text')
                        ->description('Unggah berkas atau isi catatan jawaban')
                        ->schema([
                            SpatieMediaLibraryFileUpload::make('submission_files')
                                ->label('File Tugas')
                                ->collection('submission_files')
                                ->disk('public')
                                ->downloadable()
                                ->preserveFilenames()
                                ->openable(),

                            Textarea::make('content')
                                ->label('Catatan Tambahan (Opsional)')
                                ->rows(3),
                        ]),
                ])->columnSpanFull(),

                Hidden::make('user_id')
                    ->default(fn () => Auth::id())
                    ->required(),

                Hidden::make('submitted_at')
                    ->default(now())
                    ->required(),
            ]);
    }
}