<?php

namespace App\Filament\Resources\Academics\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;


class AcademicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the academic.')
                    ->schema([
                        TextInput::make('nameEn')->label('Name')->default(null),
                        Textarea::make('contentsEn')->label('Content')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the academic.')
                    ->schema([
                        TextInput::make('nameAr')->label('Name')->default(null),
                        Textarea::make('contentsAr')->label('Content')->default(null),
                    ]),

                Section::make('General Information')
                    ->description('Provide the basic details and public-facing information for the academic.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('active'),
                                TextInput::make('displayOrder')->numeric()->default(10000),
                            ]),
                        FileUpload::make('image')
                            ->image(),
                        TextInput::make('academicOwnerId')->numeric()->default(null),
                    ]),

                Section::make('Pricing & Ratings')
                    ->description('Define the pricing and rating attributes for the academic.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('allLevelsPrice')->numeric()->default(0.0),
                                TextInput::make('rate')->numeric()->default(5),
                                TextInput::make('totalRates')->numeric()->default(0),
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

                Section::make('Video Links')
                    ->description('Provide the links for the promotional videos.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('videoAndroidLink')->default(null),
                                TextInput::make('videoIosLink')->default(null),
                            ]),
                    ]),
            ]);
    }
}
