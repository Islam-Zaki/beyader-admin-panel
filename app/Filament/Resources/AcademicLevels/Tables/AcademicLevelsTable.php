<?php

namespace App\Filament\Resources\AcademicLevels\Tables;

use App\Filament\Resources\AcademicLevels\AcademicLevelResource;
use App\Models\AcademicLevel;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use App\Models\Academic;
use Illuminate\Database\Eloquent\Builder;

class AcademicLevelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academic.nameEn')
                    ->label('Academic')
                    ->sortable(),
                TextColumn::make('nameEn')
                    ->searchable()
                    ->label('Name (English)'),
                TextColumn::make('nameAr')
                    ->searchable()
                    ->label('Name (Arabic)'),
                TextColumn::make('displayOrder')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('levelPrice')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('rate')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('rateCount')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('active')
                    ->boolean(),
                TextColumn::make('google_product_id')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('apple_product_id')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('academicId')
                    ->label('Academic')
                    ->relationship('academic', 'nameEn', fn (Builder $query) => $query->whereNotNull('nameEn'))
                    ->searchable()
                    ->preload(),

                TernaryFilter::make('active')
                    ->label('Active Status')
                    ->boolean()
                    ->trueLabel('Active')
                    ->falseLabel('Inactive')
                    ->native(false),
                
                TernaryFilter::make('rate')
                    ->label('Rated')
                    ->boolean()
                    ->trueLabel('Rated')
                    ->falseLabel('Not Rated')
                    ->native(false),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                Action::make('viewCourses')
                    ->label('View Courses')
                    ->icon('heroicon-o-book-open')
                    ->url(fn (AcademicLevel $record): string => AcademicLevelResource::getUrl('courses', ['record' => $record])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}