<?php

namespace App\Filament\Admin\Resources\Sections\Schemas;

use Doriiaan\FilamentAstrotomic\Schemas\Components\TranslatableTabs;
use Doriiaan\FilamentAstrotomic\TranslatableTab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
class SectionForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema
            ->components([
                TranslatableTabs::make()
                    ->localeTabSchema(fn (TranslatableTab $tab) => [
                        
                        TextInput::make($tab->makeName('name'))
                            ->required(),
                        Textarea::make($tab->makeName('description'))
                            ->required()
                    ])
            ]);
    }
}

               