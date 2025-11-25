<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('subject')
                    ->placeholder('-'),
                TextEntry::make('postBody')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('userId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('publishDate')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('likesCount')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('commentsCount')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('type')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('lang')
                    ->placeholder('-'),
                TextEntry::make('likes')
                    ->placeholder('-')
                    ->columnSpanFull(),
            ]);
    }
}
