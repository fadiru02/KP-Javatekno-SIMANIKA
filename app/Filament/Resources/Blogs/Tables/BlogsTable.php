<?php

namespace App\Filament\Resources\Blogs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Panel;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Tables\Table;

class BlogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                        Split::make([
                            ImageColumn::make('cover')
                                ->label('Cover Blog')
                                ->imageHeight(120)
                                ->width(180)
                                ->extraImgAttributes(['class' => 'rounded-md'])
                                ->getStateUsing(fn ($record) => $record->getFirstMediaUrl('cover'))
                                ->defaultImageUrl(asset('storage/images/placeholder-cover.png'))
                                ->grow(false),
                            Stack::make([
                                TextColumn::make('title')
                                    ->label('Judul Blog')
                                    ->weight('bold')
                                    ->searchable()
                                    ->sortable(),

                                TextColumn::make('author.name')
                                    ->label('Penulis')
                                    ->searchable()
                                    ->sortable(),

                                TextColumn::make('created_at')
                                    ->label('Tanggal Dibuat')
                                    ->dateTime('d M Y H:i:s')
                                    ->sortable()
                                    ->color('gray'),
                            ])
                        ]),
                        Panel::make([
                            ViewColumn::make('content')
                                ->view('filament.tables.columns.blog-content-panel'),
                        ])->collapsible(),
                    ])
                    ->contentGrid([
                            'sm' => 1,
                            'md' => 1,
                            'lg' => 2,
                        ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}