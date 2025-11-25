<?php

namespace App\Filament\Resources\Courses\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the course.')
                    ->schema([
                        TextInput::make('titleEn')->label('Title')->default(null),
                        TextInput::make('subTitleEn')->label('Subtitle')->default(null),
                        Textarea::make('descriptionEn')->label('Description')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the course.')
                    ->schema([
                        TextInput::make('titleAr')->label('Title')->default(null),
                        TextInput::make('subTitleAr')->label('Subtitle')->default(null),
                        Textarea::make('descriptionAr')->label('Description')->default(null),
                    ]),

                Section::make('General Information')
                    ->description('Provide the basic details for the course.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('displayOrder')->numeric()->default(10000),
                                DateTimePicker::make('creationDate'),
                                Toggle::make('active'),
                            ]),
                        FileUpload::make('coverImage')->image(),
                        TextInput::make('descriptionFile')->default(null),
                    ]),

                Section::make('Details')
                    ->description('Provide additional details for the course.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('academicId')->numeric()->default(null),
                                TextInput::make('academyLevelId')->numeric()->default(1),
                                TextInput::make('categoryIds')->default(null),
                                TextInput::make('tags')->default(null),
                                TextInput::make('lessonsCount')->numeric()->default(0),
                                TextInput::make('viewsCount')->numeric()->default(0),
                            ]),
                    ]),

                Section::make('Rating')
                    ->description('Configure rating for the course.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('rate')->numeric()->default(5),
                                TextInput::make('totalRates')->numeric()->default(0),
                            ]),
                    ]),
            ]);
    }
}