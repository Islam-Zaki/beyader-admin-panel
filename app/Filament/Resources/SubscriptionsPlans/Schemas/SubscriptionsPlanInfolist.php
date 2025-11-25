<?php

namespace App\Filament\Resources\SubscriptionsPlans\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SubscriptionsPlanInfolist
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
                    ->placeholder('-'),
                TextEntry::make('descriptionAr')
                    ->placeholder('-'),
                TextEntry::make('fees')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('payed')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('periodDays')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('periodMonths')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('displayOrder')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('defaultPlan')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('planId')
                    ->placeholder('-'),
                TextEntry::make('iosPlanId')
                    ->placeholder('-'),
                IconEntry::make('active')
                    ->boolean()
                    ->placeholder('-'),
                TextEntry::make('google_product_id')
                    ->placeholder('-'),
                TextEntry::make('apple_product_id')
                    ->placeholder('-'),
            ]);
    }
}
