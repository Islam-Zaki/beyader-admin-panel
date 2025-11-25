<?php

namespace App\Filament\Resources\SubscriptionsPlans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubscriptionsPlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titleEn')
                    ->searchable(),
                TextColumn::make('titleAr')
                    ->searchable(),
                TextColumn::make('descriptionEn')
                    ->searchable(),
                TextColumn::make('descriptionAr')
                    ->searchable(),
                TextColumn::make('fees')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('payed')
                    ->boolean(),
                TextColumn::make('periodDays')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('periodMonths')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('displayOrder')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('defaultPlan')
                    ->boolean(),
                TextColumn::make('planId')
                    ->searchable(),
                TextColumn::make('iosPlanId')
                    ->searchable(),
                IconColumn::make('active')
                    ->boolean(),
                TextColumn::make('google_product_id')
                    ->searchable(),
                TextColumn::make('apple_product_id')
                    ->searchable(),
            ])
            ->filters([
                //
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
