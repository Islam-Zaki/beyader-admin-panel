<?php

namespace App\Filament\Resources\Reviews\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReviewInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('courseId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('userId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('review')
                    ->placeholder('-'),
                IconEntry::make('rate')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('reviewDate')
                    ->dateTime()
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
            ]);
    }
}
