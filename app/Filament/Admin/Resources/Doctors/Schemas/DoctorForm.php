<?php

namespace App\Filament\Admin\Resources\Doctors\Schemas;

use App\Models\SectionTranslation;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Actions\CreateAction;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Columns\SelectColumn;

class DoctorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema

            ->components([
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(),
              SelectColumn::make('section_id')
                    ->label('Section')
                    ->options(SectionTranslation::query()->where('locale', app()->getLocale())->pluck('name', 'section_id'))
                    ->searchableOptions(),
                TextInput::make('phone')
                    ->tel(),
                Toggle::make('status')
                    ->required(),
                DateTimePicker::make('signed_at'),
            ]);
    }

   
}
