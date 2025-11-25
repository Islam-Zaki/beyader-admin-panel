<?php

namespace App\Filament\Resources\Academics\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;
use App\Models\Academic;
use App\Filament\Resources\Academics\AcademicResource;
use App\Filament\Resources\Academics\Pages\ViewAcademicLevels;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
use App\Models\AcademicOwner;
use Illuminate\Database\Eloquent\Builder;

class AcademicsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academicOwner.nameEn')
                    ->label('Academic Owner')
                    ->sortable(),
                TextColumn::make('nameEn')
                    ->searchable(),
                TextColumn::make('nameAr')
                    ->searchable(),
                IconColumn::make('active')
                    ->boolean(),
                TextColumn::make('rate')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('totalRates')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([
                SelectFilter::make('academicOwnerId')
                    ->label('Academic Owner')
                    ->relationship('academicOwner', 'nameEn', fn (Builder $query) => $query->whereNotNull('nameEn'))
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
                Action::make('levels')
                ->label('View Levels')
                ->icon('heroicon-o-bars-3')
                ->url(fn (Academic $record): string => ViewAcademicLevels::getUrl(['record' => $record->getKey()])),            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
