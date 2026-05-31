<?php

namespace App\Filament\Admin\Resources\Sections\Pages;

use Doriiaan\FilamentAstrotomic\Resources\Pages\CreateTranslatable;
use App\Filament\Admin\Resources\Sections\SectionResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;
use Illuminate\Support\Arr;

class CreateSection extends CreateRecord
{
    use CreateTranslatable;
    protected static string $resource = SectionResource::class;


    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Section Created')
            ->body('The section has been created successfully.');
    }

   
}
