<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the country.')
                    ->schema([
                        TextInput::make('name_en')->label('Name')->default(null),
                        TextInput::make('currency_en')->label('Currency')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the country.')
                    ->schema([
                        TextInput::make('name_ar')->label('Name')->default(null),
                        TextInput::make('currency_ar')->label('Currency')->default(null),
                    ]),

                Section::make('General Information')
                    ->description('Provide the basic details for the country.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title_shortcut')->required(),
                                TextInput::make('phone_num')->tel()->required(),
                                TextInput::make('time_zone')->numeric()->default(null), // Moved here
                                TextInput::make('status')->numeric()->default(0), // Paired with delivery
                                Toggle::make('delivery'), // Paired with status
                            ]),
                    ]),
            ]);
    }
}
