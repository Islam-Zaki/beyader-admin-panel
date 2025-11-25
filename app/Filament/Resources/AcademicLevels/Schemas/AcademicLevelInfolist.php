<?php

namespace App\Filament\Resources\AcademicLevels\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AcademicLevelInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('academicId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('nameEn')
                    ->placeholder('-'),
                TextEntry::make('nameAr')
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('levelPrice')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('rate')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('rateCount')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('google_product_id')
                    ->placeholder('-'),
                TextEntry::make('apple_product_id')
                    ->placeholder('-'),
                TextEntry::make('levelDescriptionAr')
                    ->placeholder('-'),
                TextEntry::make('levelDescriptionEn')
                    ->placeholder('-'),
            ]);
    }
}
