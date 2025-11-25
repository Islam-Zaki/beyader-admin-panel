<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Information')
                    ->description('Provide the basic details for the post.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('subject')->default(null),
                                TextInput::make('userId')->numeric()->default(null),
                                DateTimePicker::make('publishDate'),
                                TextInput::make('displayOrder')->numeric()->default(10000),
                                TextInput::make('lang')->default('Ar'),
                                Toggle::make('active'),
                                Toggle::make('type'),
                            ]),
                    ]),

                Section::make('Content')
                    ->description('Provide the content for the post.')
                    ->schema([
                        Textarea::make('postBody')->default(null),
                    ]),

                Section::make('Analytics')
                    ->description('Provide the analytics for the post.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('likesCount')->numeric()->default(0),
                                TextInput::make('commentsCount')->numeric()->default(0),
                            ]),
                        Textarea::make('likes')->default(null),
                    ]),
            ]);
    }
}
