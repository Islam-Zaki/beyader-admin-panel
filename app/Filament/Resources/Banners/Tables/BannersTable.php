<?php

namespace App\Filament\Resources\Banners\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;

class BannersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable(),
                IconColumn::make('type')
                    ->boolean(),
                TextColumn::make('page')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('size')
                    ->boolean(),
                TextColumn::make('detailsPage')
                    ->searchable(),
                TextColumn::make('detailsId')
                    ->numeric()
                    ->sortable(),
                ImageColumn::make('image'),
                TextColumn::make('bigImage')
                    ->searchable(),
                TextColumn::make('views')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('startDate')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('endDate')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('displayOrder')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('url')
                    ->searchable(),
                IconColumn::make('active')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('active')
                    ->label('Active Status')
                    ->boolean()
                    ->trueLabel('Active')
                    ->falseLabel('Inactive')
                    ->native(false),

                TernaryFilter::make('type')
                    ->label('Type')
                    ->boolean()
                    ->trueLabel('Type True') // Placeholder, replace with actual meaning
                    ->falseLabel('Type False') // Placeholder, replace with actual meaning
                    ->native(false),
                
                TernaryFilter::make('size')
                    ->label('Size')
                    ->boolean()
                    ->trueLabel('Large') // Placeholder, replace with actual meaning
                    ->falseLabel('Small') // Placeholder, replace with actual meaning
                    ->native(false),

                Filter::make('page')
                    ->form([
                        TextInput::make('page')
                            ->numeric()
                            ->label('Page (equals)')
                            ->placeholder('e.g. 1'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['page'],
                                fn (Builder $query, $page): Builder => $query->where('page', $page),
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