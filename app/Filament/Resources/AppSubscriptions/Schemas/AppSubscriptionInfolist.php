<?php

namespace App\Filament\Resources\AppSubscriptions\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class AppSubscriptionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Details')
                    ->schema([
                        TextEntry::make('user')
                            ->label('User')
                            ->formatStateUsing(fn ($state) => $state ? $state->firstName . ' ' . $state->lastName : '')
                            ->url(fn ($record) => $record->user ? \App\Filament\Resources\Users\UserResource::getUrl('edit', ['record' => $record->user->id]) : null),
                    ]),
                Section::make('Subscription Details')
                    ->schema([
                        TextEntry::make('academic.nameEn')
                            ->label('Academy'),
                        TextEntry::make('academicLevel.nameEn')
                            ->label('Academic Level'),
                        TextEntry::make('plan.titleEn')
                            ->label('Plan Name'),
                        TextEntry::make('plan.descriptionEn')
                            ->label('Plan Description'),
                        TextEntry::make('plan.fees')
                            ->label('Plan Price')
                            ->money('usd'),
                        TextEntry::make('subscriptionEndDate')
                            ->label('Subscription End Date')
                            ->dateTime(),
                        TextEntry::make('payedValue')
                            ->label('Paid Value')
                            ->money('usd'),
                    ])->columns(2),
            ]);
    }
}
