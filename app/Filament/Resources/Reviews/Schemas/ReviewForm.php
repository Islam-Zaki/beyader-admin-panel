<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Information')
                    ->description('Provide the basic details for the review.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('courseId')->numeric()->default(null),
                                TextInput::make('userId')->numeric()->default(null),
                                DateTimePicker::make('reviewDate'),
                                Toggle::make('active'),
                            ]),
                    ]),

                Section::make('Review')
                    ->description('Provide the review content and rate.')
                    ->schema([
                        TextInput::make('review')->default(null),
                        Toggle::make('rate'),
                    ]),
            ]);
    }
}
