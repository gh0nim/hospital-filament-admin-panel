<?php

namespace App\Filament\Admin\Resources\Doctors\Pages;

use App\Filament\Admin\Resources\Doctors\DoctorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Doctor;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class ListDoctors extends ListRecords
{
    protected static string $resource = DoctorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(__('messages.add_doctor'))
             
        ];
    }


    public function getTabs(): array
    {
        return [
            __('messages.all') => Tab::make()->icon('heroicon-m-user-group'),
            __('messages.active') => Tab::make()
                ->badge(Doctor::query()->where('status', true)->count())
                ->badgeColor('success')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', true)),
            __('messages.inactive') => Tab::make()
                ->badge(Doctor::query()->where('status', false)->count())
                ->badgeColor('danger')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', false)),

        ];
    }
    public function getDefaultActiveTab(): string | int | null
    {
        return 'inactive';
    }
}
