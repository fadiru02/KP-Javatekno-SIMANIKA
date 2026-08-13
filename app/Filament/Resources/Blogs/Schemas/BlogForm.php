<?php

namespace App\Filament\Resources\Blogs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BlogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Blog Details')
                        ->icon('heroicon-m-document-text')
                        ->description('Isi detail blog yang ingin dibuat')
                        ->schema([
                            Hidden::make('author_id')
                                ->default(fn () => Auth::id()),
                            Section::make('Heading')
                                ->inlineLabel()
                                ->schema([
                                    SpatieMediaLibraryFileUpload::make('cover')
                                        ->disk('public')
                                        ->collection('cover')
                                        ->image()
                                        ->imageEditor()
                                        ->required(),
                                    TextInput::make('title')
                                        ->label('Judul Blog')
                                        ->markAsRequired(false)
                                        ->live(onBlur: true)
                                        ->unique(ignoreRecord: true)
                                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state)))
                                        ->required(),
                                    TextInput::make('slug')
                                        ->label('Slug')
                                        ->markAsRequired(false)
                                        ->live(onBlur: true)
                                        ->unique(ignoreRecord: true)
                                        ->required()
                                        ->readOnly(),
                                ]),

                            Section::make('Blog Contents')
                                ->schema([
                                    Repeater::make('Contents')
                                        ->hiddenLabel()
                                        ->relationship('content')
                                        ->schema([
                                            MarkdownEditor::make('body')
                                                ->label('Konten Blog')
                                                ->markAsRequired(false)
                                                ->required(),
                                            SpatieMediaLibraryFileUpload::make('content_files')
                                                ->label('Upload File')
                                                ->collection('content_files')
                                                ->disk('public')
                                                ->maxSize(10240)
                                                ->downloadable()
                                                ->openable()
                                                ->preserveFilenames()
                                                ->acceptedFileTypes([
                                                    'application/pdf',
                                                    'image/*',
                                                    'application/msword',
                                                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                                ]),
                                            TextInput::make('video_url')
                                                ->label('URL Video')
                                                ->url()
                                                ->placeholder('https://www.youtube.com/watch?v=example')
                                                ->helperText('Masukkan URL video dari YouTube atau platform lainnya'),
                                        ]),
                                ]),
                        ]),
                ])->columnSpanFull(),
            ]);
    }
}
