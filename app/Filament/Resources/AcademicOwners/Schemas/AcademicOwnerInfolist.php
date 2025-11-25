<?php

namespace App\Filament\Resources\AcademicOwners\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AcademicOwnerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nameEn')
                    ->placeholder('-'),
                TextEntry::make('nameAr')
                    ->placeholder('-'),
                TextEntry::make('bioEn')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('bioAr')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('creationDate')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('phone')
                    ->placeholder('-'),
                TextEntry::make('web')
                    ->placeholder('-'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean(),
                TextEntry::make('commission')
                    ->numeric()
                    ->placeholder('-'),
            ]);
    }
}
