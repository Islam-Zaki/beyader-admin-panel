<?php

namespace App\Filament\Resources\Faqs\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FaqInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('questionAr')
                    ->placeholder('-'),
                TextEntry::make('questionEn')
                    ->placeholder('-'),
                TextEntry::make('answerAr')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('answerEn')
                    ->placeholder('-')
                    ->columnSpanFull(),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
            ]);
    }
}
