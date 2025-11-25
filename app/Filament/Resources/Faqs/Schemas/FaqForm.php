<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English question and answer.')
                    ->schema([
                        TextInput::make('questionEn')->label('Question')->default(null),
                        Textarea::make('answerEn')->label('Answer')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic question and answer.')
                    ->schema([
                        TextInput::make('questionAr')->label('Question')->default(null),
                        Textarea::make('answerAr')->label('Answer')->default(null),
                    ]),

                Section::make('General Information')
                    ->description('Provide the basic details for the FAQ.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('active'),
                                TextInput::make('displayOrder')->numeric()->default(10000),
                            ]),
                    ]),
            ]);
    }
}