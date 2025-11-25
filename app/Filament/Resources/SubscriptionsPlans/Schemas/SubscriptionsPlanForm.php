<?php

namespace App\Filament\Resources\SubscriptionsPlans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubscriptionsPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the subscription plan.')
                    ->schema([
                        TextInput::make('titleEn')->label('Title')->default(null),
                        TextInput::make('descriptionEn')->label('Description')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the subscription plan.')
                    ->schema([
                        TextInput::make('titleAr')->label('Title')->default(null),
                        TextInput::make('descriptionAr')->label('Description')->default(null),
                    ]),

                Section::make('General Information')
                    ->description('Provide the basic details for the subscription plan.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('displayOrder')->numeric()->default(10000),
                                Toggle::make('active'),
                                Toggle::make('defaultPlan'),
                            ]),
                    ]),

                Section::make('Plan Details')
                    ->description('Provide the details for the subscription plan.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('fees')->numeric()->default(null),
                                TextInput::make('periodDays')->numeric()->default(0),
                                TextInput::make('periodMonths')->numeric()->default(0),
                                Toggle::make('payed'),
                            ]),
                    ]),

                Section::make('Platform IDs')
                    ->description('Provide the platform IDs for the subscription plan.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('planId')->default(null),
                                TextInput::make('iosPlanId')->default(null),
                                TextInput::make('google_product_id')->default(null),
                                TextInput::make('apple_product_id')->default(null),
                            ]),
                    ]),
            ]);
    }
}