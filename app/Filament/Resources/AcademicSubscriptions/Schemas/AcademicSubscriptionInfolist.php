<?php

namespace App\Filament\Resources\AcademicSubscriptions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;


class AcademicSubscriptionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextEntry::make('user')
                    ->label('User')
                    ->formatStateUsing(fn ($state) => $state ? $state->firstName . ' ' . $state->lastName : '')
                    ->url(fn ($record) => $record->user ? \App\Filament\Resources\Users\UserResource::getUrl('edit', ['record' => $record->user->id]) : null),
                TextEntry::make('academic.nameEn')
                    ->label('Academy'),
                TextEntry::make('academicLevel.nameEn')
                    ->label('Academic Level'),
                TextEntry::make('subscripDate')
                    ->label('Subscription Date')
                    ->date(),
                TextEntry::make('subscriptionEndDate')
                    ->label('Subscription End Date')
                    ->dateTime(),
                TextEntry::make('payedValue')
                    ->label('Paid Value')
                    ->money('usd'),
                TextEntry::make('paymentGateway')
                    ->label('Payment Gateway'),
                TextEntry::make('paymentMethod')
                    ->label('Payment Method')
                    ->formatStateUsing(fn (string $state): string => $state ? 'Card' : 'Cash'),
                TextEntry::make('paymentRefrence')
                    ->label('Payment Reference'),
                TextEntry::make('platform')
                    ->label('Platform')
                    ->formatStateUsing(fn (string $state): string => $state ? 'Android' : 'iOS'),
            ]);
    }
}
