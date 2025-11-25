<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the category.')
                    ->schema([
                        TextInput::make('titleEn')->label('Title')->default(null),
                        Textarea::make('descriptionEn')->label('Description')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the category.')
                    ->schema([
                        TextInput::make('titleAr')->label('Title')->default(null),
                        Textarea::make('descriptionAr')->label('Description')->default(null),
                    ]),

                Section::make('General Information')
                    ->description('Provide the basic details for the category.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('displayOrder')->numeric()->default(10000),
                                TextInput::make('parentId')->numeric()->default(0),
                                Toggle::make('active'),
                                Toggle::make('type'),
                            ]),
                    ]),
            ]);
    }
}