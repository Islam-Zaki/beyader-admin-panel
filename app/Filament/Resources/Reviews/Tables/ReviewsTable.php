<?php

namespace App\Filament\Resources\Reviews\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ReviewsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('course.titleEn')
                    ->label('Course')
                    ->sortable(),
                TextColumn::make('user.firstName')
                    ->label('User First Name')
                    ->searchable(),
                TextColumn::make('user.lastName')
                    ->label('User Last Name')
                    ->searchable(),
                TextColumn::make('review')
                    ->searchable(),
                IconColumn::make('rate')
                    ->boolean(),
                TextColumn::make('reviewDate')
                    ->dateTime()
                    ->sortable(),
                IconColumn::make('active')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('courseId')
                    ->label('Course')
                    ->relationship('course', 'titleEn', fn (Builder $query) => $query->whereNotNull('titleEn'))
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
                
                Filter::make('rate')
                    ->form([
                        TextInput::make('rate_from')
                            ->numeric()
                            ->label('Rate From')
                            ->placeholder('e.g. 1'),
                        TextInput::make('rate_to')
                            ->numeric()
                            ->label('Rate To')
                            ->placeholder('e.g. 5'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['rate_from'],
                                fn (Builder $query, $value): Builder => $query->where('rate', '>=', $value),
                            )
                            ->when(
                                $data['rate_to'],
                                fn (Builder $query, $value): Builder => $query->where('rate', '<=', $value),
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