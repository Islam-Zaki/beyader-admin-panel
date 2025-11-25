<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subject')
                    ->searchable(),
                TextColumn::make('user.firstName')
                    ->label('User First Name')
                    ->searchable(),
                TextColumn::make('user.lastName')
                    ->label('User Last Name')
                    ->searchable(),
                TextColumn::make('publishDate')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('likesCount')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('commentsCount')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('active')
                    ->boolean(),
                TextColumn::make('displayOrder')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('type')
                    ->boolean(),
                TextColumn::make('lang')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('userId')
                    ->label('User')
                    ->relationship('user', 'firstName')
                    ->getOptionLabelFromRecordUsing(fn (Model $record) => "{$record->firstName} {$record->lastName}")
                    ->searchable()
                    ->preload(),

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

                SelectFilter::make('lang')
                    ->label('Language')
                    ->options([
                        'Ar' => 'Arabic',
                        'En' => 'English',
                    ])
                    ->searchable(),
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