<?php

namespace App\Filament\Resources\AppSubscriptions\Tables;

use App\Filament\Resources\AppSubscriptions\AppSubscriptionResource;
use App\Models\User;
use App\Models\Subscription;
use App\Models\SubscriptionsPlan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Model;

class AppSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.firstName')
                    ->label('First Name')
                    ->searchable(),
                TextColumn::make('user.lastName')
                    ->label('Last Name')
                    ->searchable(),
                TextColumn::make('plan.titleEn')
                    ->label('Plan')
                    ->searchable(),
                TextColumn::make('subscripDate')
                    ->date()
                    ->sortable(),
                TextColumn::make('subscriptionEndDate')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('payedValue')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('userId')
                    ->label('User')
                    ->options(function () {
                        return User::whereHas('subscriptions', function ($query) {
                            $query->where('planId', '>', 0);
                        })->pluck('firstName', 'id');
                    })
                    ->searchable()
                    ->preload(),

                SelectFilter::make('planId')
                    ->label('Subscription Plan')
                    ->options(function () {
                        return SubscriptionsPlan::where('id', '>', 0)->pluck('titleEn', 'id');
                    })
                    ->searchable()
                    ->preload(),
                
                TernaryFilter::make('paymentMethod')
                    ->label('Payment Method')
                    ->boolean()
                    ->trueLabel('Online')
                    ->falseLabel('Manual')
                    ->native(false),

                TernaryFilter::make('platform')
                    ->label('Platform')
                    ->boolean()
                    ->trueLabel('iOS')
                    ->falseLabel('Android')
                    ->native(false),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}