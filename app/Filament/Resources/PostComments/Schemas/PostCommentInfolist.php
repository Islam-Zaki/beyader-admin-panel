<?php

namespace App\Filament\Resources\PostComments\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PostCommentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('postId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('userId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('comment')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('publishDate')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('lang')
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
            ]);
    }
}
