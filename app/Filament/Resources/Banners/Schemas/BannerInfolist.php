<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BannerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')
                    ->placeholder('-'),
                IconEntry::make('type')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('page')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('size')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('detailsPage')
                    ->placeholder('-'),
                TextEntry::make('detailsId')
                    ->numeric()
                    ->placeholder('-'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                TextEntry::make('bigImage')
                    ->placeholder('-'),
                TextEntry::make('views')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('startDate')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('endDate')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('url')
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
            ]);
    }
}
