<?php

namespace App\Filament\Resources\SeoSettings\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SeoSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('page_label')
                    ->label('Page Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('page_key')
                    ->label('Frontend URL')
                    ->searchable(),

                TextColumn::make('meta_title')
                    ->label('Meta Title')
                    ->limit(40),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
