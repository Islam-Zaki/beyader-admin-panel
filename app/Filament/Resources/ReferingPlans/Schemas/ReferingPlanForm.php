<?php

namespace App\Filament\Resources\ReferingPlans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReferingPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the referring plan.')
                    ->schema([
                        TextInput::make('TitleEn')->label('Title')->default(null),
                        TextInput::make('subTitleEn')->label('Subtitle')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the referring plan.')
                    ->schema([
                        TextInput::make('TitleAr')->label('Title')->default(null),
                        TextInput::make('subTitleAr')->label('Subtitle')->default(null),
                    ]),

                Section::make('Plan Details')
                    ->description('Provide the details for the referring plan.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('displayOrder')->numeric()->default(10000),
                                TextInput::make('friendsNumber')->numeric()->default(1),
                                TextInput::make('addedDays')->numeric()->default(1),
                            ]),
                    ]),
            ]);
    }
}