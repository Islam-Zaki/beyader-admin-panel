<?php

namespace App\Filament\Resources\Academics\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AcademicInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('academicOwnerId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('nameEn')
                    ->placeholder('-'),
                TextEntry::make('nameAr')
                    ->placeholder('-'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                TextEntry::make('contentsAr')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('contentsEn')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('allLevelsPrice')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('google_product_id')
                    ->placeholder('-'),
                TextEntry::make('apple_product_id')
                    ->placeholder('-'),
                TextEntry::make('rate')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('totalRates')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('videoAndroidLink')
                    ->placeholder('-'),
                TextEntry::make('videoIosLink')
                    ->placeholder('-'),
            ]);
    }
}
