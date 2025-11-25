<?php

namespace App\Filament\Resources\AcademicLevels\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AcademicLevelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the academic level.')
                    ->schema([
                        TextInput::make('nameEn')->label('Name')->default(null),
                        Textarea::make('levelDescriptionEn')->label('Description')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the academic level.')
                    ->schema([
                        TextInput::make('nameAr')->label('Name')->default(null),
                        Textarea::make('levelDescriptionAr')->label('Description')->default(null),
                    ]),

                Section::make('General Details')
                    ->description('Provide the general details for the academic level.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('active'),
                                TextInput::make('displayOrder')->numeric()->default(10000),
                            ]),
                        Select::make('academicId')
                            ->relationship(name: 'academic', titleAttribute: 'nameEn')
                    ]),

                Section::make('Pricing & Ratings')
                    ->description('Define the pricing and rating attributes for the academic level.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('levelPrice')->numeric()->default(0.0),
                                Toggle::make('rate'),
                                TextInput::make('rateCount')->numeric()->default(0),
                            ]),
                    ]),

                Section::make('App Store Integration')
                    ->description('Enter the product IDs for app store purchases.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('google_product_id')->default(null),
                                TextInput::make('apple_product_id')->default(null),
                            ]),
                    ]),
            ]);
    }
}