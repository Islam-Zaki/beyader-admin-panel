<?php

namespace App\Filament\Resources\Admins\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AdminInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),

                TextEntry::make('type')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('deviceToken')
                    ->placeholder('-'),
                TextEntry::make('lastAccessDate')
                    ->dateTime()
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('activationCode')
                    ->placeholder('-'),
                TextEntry::make('academyId')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
