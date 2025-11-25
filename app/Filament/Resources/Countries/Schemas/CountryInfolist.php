<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CountryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title_shortcut'),
                TextEntry::make('name_en')
                    ->placeholder('-'),
                TextEntry::make('name_ar')
                    ->placeholder('-'),
                TextEntry::make('phone_num'),
                TextEntry::make('status')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('time_zone')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('currency_en')
                    ->placeholder('-'),
                TextEntry::make('currency_ar')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                IconEntry::make('delivery')
                    ->boolean()
                    ->placeholder('-'),
            ]);
    }
}
