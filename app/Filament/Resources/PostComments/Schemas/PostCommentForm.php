<?php

namespace App\Filament\Resources\PostComments\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostCommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Information')
                    ->description('Provide the basic details for the post comment.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('postId')->numeric()->default(null),
                                TextInput::make('userId')->numeric()->default(null),
                                TextInput::make('lang')->default('Ar'),
                                TextInput::make('displayOrder')->numeric()->default(10000),
                                DateTimePicker::make('publishDate'),
                                Toggle::make('active'),
                            ]),
                    ]),

                Section::make('Comment')
                    ->description('Provide the content for the comment.')
                    ->schema([
                        Textarea::make('comment')->default(null),
                    ]),
            ]);
    }
}
