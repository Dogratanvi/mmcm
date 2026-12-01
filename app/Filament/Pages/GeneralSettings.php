<?php

namespace App\Filament\Pages;

use App\Models\TrackingSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GeneralSettings extends Page
{
    protected static ?string $navigationLabel = 'General Settings';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'General Settings';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = TrackingSetting::query()->firstOrCreate([]);

        $this->form->fill($setting->toArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Website Identity')
                    ->description('Control the name and branding shown across your website.')
                    ->icon('heroicon-o-building-office')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Site Name')
                            ->placeholder('MMCM')
                            ->maxLength(255),

                        TextInput::make('tagline')
                            ->label('Tag Line')
                            ->placeholder('Your short website description')
                            ->maxLength(255),

                        FileUpload::make('logo')
                            ->label('Website Logo')
                            ->image()
                            ->disk('public')
                            ->directory('branding')
                            ->imagePreviewHeight('120')
                            ->maxSize(2048)
                            ->columnSpanFull(),

                        FileUpload::make('favicon')
                            ->label('Favicon')
                            ->image()
                            ->disk('public')
                            ->directory('branding')
                            ->imagePreviewHeight('80')
                            ->acceptedFileTypes(['image/png', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml'])
                            ->maxSize(1024)
                            ->columnSpanFull(),
                    ]),

                Section::make('Analytics & Tracking')
                    ->description('Add platform IDs used to measure website activity.')
                    ->icon('heroicon-o-chart-bar')
                    ->columns(2)
                    ->schema([
                        TextInput::make('ga4_measurement_id')
                            ->label('Google Analytics 4 ID')
                            ->placeholder('G-XXXXXXXXXX')
                            ->helperText('Example: G-XXXXXXXXXX'),

                        TextInput::make('gtm_container_id')
                            ->label('Google Tag Manager ID')
                            ->placeholder('GTM-XXXXXXX')
                            ->helperText('Example: GTM-XXXXXXX'),

                        TextInput::make('meta_pixel_id')
                            ->label('Meta Pixel ID')
                            ->placeholder('Enter your Meta Pixel ID'),

                        TextInput::make('google_ads_conversion_id')
                            ->label('Google Ads Conversion ID')
                            ->placeholder('AW-XXXXXXXXXX'),
                    ]),

                Section::make('Search & Verification')
                    ->description('Verify ownership and identify the website with search engines.')
                    ->icon('heroicon-o-magnifying-glass')
                    ->columns(2)
                    ->schema([
                        TextInput::make('google_verification')
                            ->label('Google Search Console Verification')
                            ->placeholder('Verification meta content'),

                        TextInput::make('bing_verification')
                            ->label('Bing Webmaster Verification')
                            ->placeholder('Verification meta content'),
                    ]),

                Section::make('Custom Scripts')
                    ->description('Paste complete script tags only. Scripts are added to the position below.')
                    ->icon('heroicon-o-code-bracket')
                    ->schema([
                        Textarea::make('header_scripts')
                            ->label('Header Script')
                            ->rows(5)
                            ->helperText('Added inside the <head> section.'),

                        Textarea::make('body_scripts')
                            ->label('Body Script')
                            ->rows(5)
                            ->helperText('Added immediately after the opening <body> tag.'),

                        Textarea::make('footer_scripts')
                            ->label('Footer Script')
                            ->rows(5)
                            ->helperText('Added before the closing </body> tag.'),
                    ]),
            ])
            ->model(TrackingSetting::class)
            ->statePath('data');
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make($this->getFormActions())
                        ->alignment($this->getFormActionsAlignment())
                        ->key('form-actions'),
                ]),
        ]);
    }

    public function save(): void
    {
        $setting = TrackingSetting::query()->firstOrCreate([]);
        $setting->update($this->form->getState());

        Notification::make()
            ->title('Settings saved')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->submit('save'),
        ];
    }
}
