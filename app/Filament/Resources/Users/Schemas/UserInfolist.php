<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('firstName')
                    ->placeholder('-'),
                TextEntry::make('lastName')
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('subscriptionLevel')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('creationDate')
                    ->dateTime()
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                IconEntry::make('loginWay')
                    ->boolean()
                    ->placeholder('-'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                TextEntry::make('subscriptionEnd')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('favorites')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('interests')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('activeLang')
                    ->placeholder('-'),
                TextEntry::make('deviceToken')
                    ->placeholder('-'),
                TextEntry::make('countryIso')
                    ->placeholder('-'),
                TextEntry::make('mobile')
                    ->placeholder('-'),
                TextEntry::make('lastAccess')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('favoritesConsultants')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('currentPlan')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('socialType')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('socialId')
                    ->placeholder('-'),
                TextEntry::make('referCode')
                    ->placeholder('-'),
                TextEntry::make('referedCount')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('favoritesLessons')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('referdBy')
                    ->numeric()
                    ->placeholder('-'),
            ]);
    }
}
