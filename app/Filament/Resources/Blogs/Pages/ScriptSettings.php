<?php

namespace App\Filament\Resources\Blogs\Pages;

use App\Filament\Resources\Blogs\BlogResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class ScriptSettings extends Page
{
    use InteractsWithRecord;

    protected static string $resource = BlogResource::class;

    protected string $view = 'filament.resources.blogs.pages.script-settings';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }
}
