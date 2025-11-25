<?php

namespace App\Filament\Resources\PostComments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PostCommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('post.subject')
                    ->label('Post Subject')
                    ->sortable(),
                TextColumn::make('user.firstName')
                    ->label('User First Name')
                    ->searchable(),
                TextColumn::make('user.lastName')
                    ->label('User Last Name')
                    ->searchable(),
                IconColumn::make('active')
                    ->boolean(),
                TextColumn::make('publishDate')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('lang')
                    ->searchable(),
                TextColumn::make('displayOrder')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('postId')
                    ->label('Post')
                    ->relationship('post', 'subject', fn (Builder $query) => $query->whereNotNull('subject'))
                    ->searchable()
                    ->preload(),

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