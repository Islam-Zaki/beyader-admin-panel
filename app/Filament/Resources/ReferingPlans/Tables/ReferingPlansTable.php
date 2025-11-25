<?php

namespace App\Filament\Resources\ReferingPlans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReferingPlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('TitleAr')
                    ->searchable(),
                TextColumn::make('TitleEn')
                    ->searchable(),
                TextColumn::make('subTitleAr')
                    ->searchable(),
                TextColumn::make('subTitleEn')
                    ->searchable(),
                TextColumn::make('friendsNumber')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('addedDays')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('displayOrder')
                    ->numeric()
                    ->sortable(),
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
