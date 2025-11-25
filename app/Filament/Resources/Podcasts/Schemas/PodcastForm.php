<?php

namespace App\Filament\Resources\Podcasts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PodcastForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the podcast playlist.')
                    ->schema([
                        TextInput::make('playlistTitleEn')->label('Playlist Title')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the podcast playlist.')
                    ->schema([
                        TextInput::make('playlistTitleAr')->label('Playlist Title')->default(null),
                    ]),

                Section::make('Playlist Information')
                    ->description('Provide the details for the podcast playlist.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('channelId')->default(null),
                                TextInput::make('playlistId')->default(null),
                            ]),
                        FileUpload::make('playListCoverImage')->image(),
                    ]),

                Section::make('Settings')
                    ->description('Configure settings for the podcast.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('displayOrder')->numeric()->default(1000),
                                Toggle::make('active'),
                            ]),
                    ]),
            ]);
    }
}