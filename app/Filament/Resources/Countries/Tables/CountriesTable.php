<?php

namespace App\Filament\Resources\Countries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;

class CountriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title_shortcut')
                    ->searchable(),
                TextColumn::make('name_en')
                    ->searchable(),
                TextColumn::make('name_ar')
                    ->searchable(),
                TextColumn::make('phone_num')
                    ->searchable(),
                TextColumn::make('status')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('time_zone')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('currency_en')
                    ->searchable(),
                TextColumn::make('currency_ar')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('delivery')
                    ->boolean(),
            ])
            ->filters([
                Filter::make('status')
                    ->form([
                        TextInput::make('status')
                            ->numeric()
                            ->label('Status (equals)')
                            ->placeholder('e.g. 0'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['status'],
                                fn (Builder $query, $status): Builder => $query->where('status', $status),
                            );
                    }),

                TernaryFilter::make('delivery')
                    ->label('Delivery Available')
                    ->boolean()
                    ->trueLabel('Yes')
                    ->falseLabel('No')
                    ->native(false),
                
                Filter::make('time_zone')
                    ->form([
                        TextInput::make('time_zone_from')
                            ->numeric()
                            ->label('Time Zone From')
                            ->placeholder('e.g. -12'),
                        TextInput::make('time_zone_to')
                            ->numeric()
                            ->label('Time Zone To')
                            ->placeholder('e.g. +14'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['time_zone_from'],
                                fn (Builder $query, $value): Builder => $query->where('time_zone', '>=', $value),
                            )
                            ->when(
                                $data['time_zone_to'],
                                fn (Builder $query, $value): Builder => $query->where('time_zone', '<=', $value),
                            );
                    }),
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
