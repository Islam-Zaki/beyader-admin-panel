<?php

namespace App\Filament\Resources\Admins\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\CheckboxList;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\AcademicOwner;
use Spatie\Permission\Models\Role;


class AdminForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('User Information')
                    ->description('Provide the basic details for the admin user.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')->default(null),
                                TextInput::make('email')->label('Email address')->email()->default(null),
                                TextInput::make('password')
                                    ->password()
                                    ->required(fn (string $operation): bool => $operation === 'create')
                                    ->rule(Password::default())
                                    ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                                    ->dehydrated(fn (?string $state): bool => filled($state))
                                    ->default(null),
                                Toggle::make('active')
                                    ->disableLabel()
                                    ->helperText('Active') 
                                    ->extraAttributes(['style' => 'margin-top: 33px;']),    
                                Select::make('academic_owner_id')
                                    ->label('Academic Owner')
                                    ->options(AcademicOwner::all()->pluck('nameEn', 'id'))
                                    ->searchable(),
                                Select::make('roles')
                                    ->relationship('roles', 'name')
                                    ->preload(),
                            ]),
                    ])->columnSpanFull(),

        
            ]);
    }
}
