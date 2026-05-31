<?php

namespace App\Filament\Admin\Resources\Sections\Pages;

use Doriiaan\FilamentAstrotomic\Resources\Pages\EditTranslatable;
use App\Filament\Admin\Resources\Sections\SectionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditSection extends EditRecord
{
    use EditTranslatable;

    protected static string $resource = SectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Section Updated')
            ->body('The section has been updated successfully.');
    }
}
