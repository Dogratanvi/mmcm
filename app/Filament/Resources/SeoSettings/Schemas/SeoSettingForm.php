<?php

namespace App\Filament\Resources\SeoSettings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SeoSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            TextInput::make('page_label')
                ->label('Page Name')
                ->placeholder('e.g. About Us')
                ->required()
                ->maxLength(255),

            TextInput::make('page_key')
                ->label('Frontend Page URL')
                ->placeholder('/about-us')
                ->helperText('Enter the existing Vue.js frontend route.')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('meta_title')
                ->label('Meta Title')
                ->placeholder('About Us | MMCM')
                ->maxLength(255),

            Textarea::make('meta_description')
                ->label('Meta Description')
                ->rows(4)
                ->maxLength(160),

            Textarea::make('meta_keywords')
                ->label('Meta Keywords')
                ->rows(2),

            TextInput::make('canonical_url')
                ->label('Canonical URL')
                ->placeholder('https://example.com/about-us')
                ->url()
                ->maxLength(2048),

            Select::make('robots')
                ->label('Search Engine Indexing')
                ->options([
                    'index,follow' => 'Index, Follow',
                    'noindex,follow' => 'No Index, Follow',
                    'index,nofollow' => 'Index, No Follow',
                    'noindex,nofollow' => 'No Index, No Follow',
                ])
                ->default('index,follow')
                ->required(),

        ]);
    }
}
