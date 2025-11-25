<?php

namespace App\Filament\Resources\ReferingPlans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ReferingPlanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('TitleAr')
                    ->placeholder('-'),
                TextEntry::make('TitleEn')
                    ->placeholder('-'),
                TextEntry::make('subTitleAr')
                    ->placeholder('-'),
                TextEntry::make('subTitleEn')
                    ->placeholder('-'),
                TextEntry::make('friendsNumber')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('addedDays')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
            ]);
    }
}
