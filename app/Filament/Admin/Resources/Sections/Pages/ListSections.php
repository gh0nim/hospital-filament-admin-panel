<?php

namespace App\Filament\Admin\Resources\Sections\Pages;

use Doriiaan\FilamentAstrotomic\Resources\Pages\ListTranslatable;

use App\Filament\Admin\Resources\Sections\SectionResource;
use App\Models\Section;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Facades\Mail;
use Filament\Actions\Action;

class ListSections extends ListRecords
{
    use ListTranslatable;
    protected static string $resource = SectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(__('messages.add_section')),
        ];
    }
}
