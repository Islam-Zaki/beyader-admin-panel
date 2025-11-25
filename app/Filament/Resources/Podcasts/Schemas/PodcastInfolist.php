<?php

namespace App\Filament\Resources\Podcasts\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PodcastInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('playlistTitleAr')
                    ->placeholder('-'),
                TextEntry::make('playlistTitleEn')
                    ->placeholder('-'),
                TextEntry::make('channelId')
                    ->placeholder('-'),
                TextEntry::make('playlistId')
                    ->placeholder('-'),
                TextEntry::make('playListCoverImage')
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
