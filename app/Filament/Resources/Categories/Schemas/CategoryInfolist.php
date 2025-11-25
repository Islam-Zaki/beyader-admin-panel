<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('titleEn')
                    ->placeholder('-'),
                TextEntry::make('titleAr')
                    ->placeholder('-'),
                TextEntry::make('descriptionEn')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('descriptionAr')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('parentId')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('type')
                    ->boolean()
                    ->placeholder('-'),
            ]);
    }
}
