<?php

namespace App\Filament\Resources\FixedPages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FixedPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the fixed page.')
                    ->schema([
                        TextInput::make('titleEn')->label('Title')->default(null),
                        Textarea::make('pageEn')->label('Page Content')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the fixed page.')
                    ->schema([
                        TextInput::make('titleAr')->label('Title')->default(null),
                        Textarea::make('pageAr')->label('Page Content')->default(null),
                    ]),

                Section::make('General Information')
                    ->description('Provide the basic details for the fixed page.')
                    ->schema([
                        TextInput::make('type')->default(null),
                    ]),
            ]);
    }
}