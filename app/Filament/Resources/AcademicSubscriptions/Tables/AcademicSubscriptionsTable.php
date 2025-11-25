<?php

namespace App\Filament\Resources\AcademicSubscriptions\Tables;

use App\Filament\Resources\AcademicSubscriptions\AcademicSubscriptionResource;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Academic;
use App\Models\AcademicLevel;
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
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Filament\Schemas\Components\Utilities\Get; 
use Filament\Schemas\Components\Utilities\Set; 

class AcademicSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.firstName')
                    ->label('First Name')
                    ->searchable(),
                TextColumn::make('user.lastName')
                    ->label('Last Name')
                    ->searchable(),
                TextColumn::make('academic.nameEn')
                    ->label('Academy')
                    ->searchable(),
                TextColumn::make('academicLevel.nameEn')
                    ->label('Academic Level')
                    ->searchable(),
                TextColumn::make('subscripDate')
                    ->date()
                    ->sortable(),
                TextColumn::make('subscriptionEndDate')
                    ->dateTime()
                    ->sortable(),

            ])
            ->filters([
                SelectFilter::make('userId')
                    ->label('User')
                    ->options(function () {
                        return User::whereHas('subscriptions', function ($query) {
                            $query->where('planId', 0);
                        })->whereNotNull('firstName')->pluck('firstName', 'id');
                    })
                    ->searchable()
                    ->preload(),

                Filter::make('academic_filters')
                    ->form([
                        Select::make('academicId')
                            ->label('Academic')
                            ->options(function () {
                                return Academic::whereHas('subscriptions', function ($query) {
                                    $query->where('planId', 0);
                                })->whereNotNull('nameEn')->pluck('nameEn', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->live(),

                        Select::make('academicLevelId')
                            ->label('Academic Level')
                            ->options(function (Get $get) {
                                $academicId = $get('academicId');
                                if (!$academicId) {
                                    return AcademicLevel::whereHas('subscriptions', function ($query) {
                                        $query->where('planId', 0);
                                    })->whereNotNull('nameEn')->pluck('nameEn', 'id');
                                }
                                return AcademicLevel::where('academicId', $academicId)
                                    ->whereHas('subscriptions', function ($query) {
                                        $query->where('planId', 0);
                                    })
                                    ->whereNotNull('nameEn')
                                    ->pluck('nameEn', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('academicLevelId', null)),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['academicId'],
                                fn (Builder $query, $academicId): Builder => $query->where('academicId', $academicId),
                            )
                            ->when(
                                $data['academicLevelId'],
                                fn (Builder $query, $academicLevelId): Builder => $query->where('academicLevelId', $academicLevelId),
                            );
                    }),
                
                TernaryFilter::make('paymentMethod')
                    ->label('Payment Method')
                    ->boolean()
                    ->trueLabel('Online')
                    ->falseLabel('Manual')
                    ->native(false),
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