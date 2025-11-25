<?php

namespace App\Filament\Resources\Courses\Tables;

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
use App\Models\Academic;
use App\Models\AcademicLevel;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Action; // Added this import
use App\Models\Course; // Added this import
use App\Filament\Resources\Courses\CourseResource; // Added this import

class CoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academic.nameEn')
                    ->label('Academic')
                    ->sortable(),
                TextColumn::make('academicLevel.nameEn')
                    ->label('Academic Level')
                    ->sortable(),
                TextColumn::make('categoryIds')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('tags')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('titleEn')
                    ->searchable(),
                TextColumn::make('titleAr')
                    ->searchable(),
                TextColumn::make('coverImage')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('lessonsCount')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('descriptionFile')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('displayOrder')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('viewsCount')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('creationDate')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('subTitleEn')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('subTitleAr')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('rate')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('totalRates')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('academicId')
                    ->label('Academic')
                    ->relationship('academic', 'nameEn', fn (Builder $query) => $query->whereNotNull('nameEn'))
                    ->searchable()
                    ->preload(),

                SelectFilter::make('academyLevelId')
                    ->label('Academic Level')
                    ->relationship('academicLevel', 'nameEn', fn (Builder $query) => $query->whereNotNull('nameEn'))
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
                        TextInput::make('rate')
                            ->numeric()
                            ->label('Rate (equals)')
                            ->placeholder('e.g. 5'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['rate'],
                                fn (Builder $query, $rate): Builder => $query->where('rate', $rate),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('viewLessons')
                    ->label('View Lessons')
                    ->icon('heroicon-o-book-open')
                    ->url(fn (Course $record): string => CourseResource::getUrl('lessons', ['record' => $record])),
                Action::make('viewReviews')
                    ->label('View Reviews')
                    ->icon('heroicon-o-star')
                    ->url(fn (Course $record): string => CourseResource::getUrl('reviews', ['record' => $record])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}