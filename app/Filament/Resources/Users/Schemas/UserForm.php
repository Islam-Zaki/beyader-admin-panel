<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Information')
                    ->description('Provide the basic details for the user.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('firstName')->default(null),
                                TextInput::make('lastName')->default(null),
                                TextInput::make('email')->label('Email address')->email()->default(null),
                                TextInput::make('mobile')->default(null),
                                Toggle::make('active'),
                            ]),
                        FileUpload::make('image')->image(),
                    ]),

                Section::make('Subscription & Plan')
                    ->description('Manage the user\'s subscription and plan details.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('subscriptionLevel')->numeric()->default(0),
                                TextInput::make('currentPlan')->numeric()->default(0),
                                DateTimePicker::make('creationDate'),
                                DateTimePicker::make('subscriptionEnd'),
                            ]),
                    ]),

                Section::make('Social & Referrals')
                    ->description('Manage social login and referral information.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('socialId')->default(null),
                                TextInput::make('referCode')->default(null),
                                TextInput::make('referedCount')->numeric()->default(0),
                                TextInput::make('referdBy')->numeric()->default(null),
                                Toggle::make('loginWay'),
                                Toggle::make('socialType'),
                            ]),
                    ]),

                Section::make('User Preferences')
                    ->description('Manage user preferences.')
                    ->schema([
                        Textarea::make('favorites')->default(null),
                        Textarea::make('interests')->default(null),
                        Textarea::make('favoritesConsultants')->default(null),
                        Textarea::make('favoritesLessons')->default(null),
                        TextInput::make('activeLang')->default('Ar'),
                    ]),

                Section::make('Device & Access')
                    ->description('Manage device and access information.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('deviceToken')->default(null),
                                TextInput::make('countryIso')->default(null),
                                DateTimePicker::make('lastAccess'),
                            ]),
                    ]),
            ]);
    }
}
