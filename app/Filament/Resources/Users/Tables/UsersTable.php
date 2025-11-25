<?php

namespace App\Filament\Resources\Users\Tables;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use App\Models\SubscriptionsPlan;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('firstName')
                    ->searchable(),
                TextColumn::make('lastName')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('subscriptionLevel')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                IconColumn::make('active')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('loginWay')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
  



                TextColumn::make('mobile')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('currentPlan')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('socialType')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('socialId')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('referCode')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('referedCount')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('referdBy')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('active')
                    ->label('Active Status')
                    ->boolean()
                    ->trueLabel('Active')
                    ->falseLabel('Inactive')
                    ->native(false),

                SelectFilter::make('countryIso')
                    ->label('Country')
                    ->options(function () {
                        return \App\Models\User::query()->whereNotNull('countryIso')->distinct()->pluck('countryIso', 'countryIso')->all();
                    })
                    ->searchable(),

                SelectFilter::make('currentPlan')
                    ->label('Subscription Plan')
                    ->options(
                        SubscriptionsPlan::whereNotNull('titleEn')->pluck('titleEn', 'id')->toArray()
                    ),
                
                TernaryFilter::make('socialType')
                    ->label('Social Login')
                    ->boolean()
                    ->trueLabel('Social Login')
                    ->falseLabel('Normal Login')
                    ->native(false),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('addAppSubscription')
                    ->label('Add App Subscription')
                    ->url(fn (User $record): string => UserResource::getUrl('manage-subscriptions', ['record' => $record, 'type' => 'app']))
                    ->icon('heroicon-o-credit-card'),
                Action::make('addAcademicSubscription')
                    ->label('Add Academic Subscription')
                    ->url(fn (User $record): string => UserResource::getUrl('manage-subscriptions', ['record' => $record, 'type' => 'academic']))
                    ->icon('heroicon-o-academic-cap'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
