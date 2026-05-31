<?php

namespace App\Filament\Admin\Resources\Patients\Schemas;

use App\Models\Doctor;
use App\Models\DoctorTranslation;
use App\Models\Patient;
use App\Models\Section;
use App\Models\SectionTranslation;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SelectColumn;
use Doriiaan\FilamentAstrotomic\Schemas\Components\TranslatableTabs;
use Doriiaan\FilamentAstrotomic\TranslatableTab;

class PatientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TranslatableTabs::make()
                    ->localeTabSchema(fn(TranslatableTab $tab) => [
                        TextInput::make($tab->makeName('name'))
                            ->required(),
                        TextInput::make($tab->makeName('phone'))
                            ->tel()
                            ->required(),
                        TextInput::make($tab->makeName('discription'))
                            ->required(),
                        DatePicker::make($tab->makeName('Date_of_Birth'))
                            ->required(),
                        SelectColumn::make($tab->makeName('gender'))
                            ->label('Gender')
                            ->options([
                                1 => 'Male',
                                2 => 'Female'
                            ]),

                        SelectColumn::make($tab->makeName('section_id'))
                            ->label('Section')
                            ->options(SectionTranslation::query()->where('locale', app()->getLocale())->pluck('name', 'section_id'))
                            ->searchableOptions(),

                        SelectColumn::make($tab->makeName('doctor_id'))
                            ->label('Doctor')
                            ->options(DoctorTranslation::query()->pluck('name', 'doctor_id'))
                            ->searchableOptions(),

                    ])

            ]);
    }
}
