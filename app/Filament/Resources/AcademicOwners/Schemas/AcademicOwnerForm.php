<?php

namespace App\Filament\Resources\AcademicOwners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AcademicOwnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('English Content')
                    ->description('Provide the English details for the academic owner.')
                    ->schema([
                        TextInput::make('nameEn')->label('Name')->default(null),
                        Textarea::make('bioEn')->label('Biography')->default(null),
                    ]),

                Section::make('Arabic Content')
                    ->description('Provide the Arabic details for the academic owner.')
                    ->schema([
                        TextInput::make('nameAr')->label('Name')->default(null),
                        Textarea::make('bioAr')->label('Biography')->default(null),
                    ]),

                Section::make('General Information')
                    ->description('Provide the basic details for the academic owner.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('displayOrder')->numeric()->default(10000),
                                // Place Toggle in its own Grid to control its layout
                                Grid::make(1)
                                    ->columnSpanFull() // Make this inner grid span full width
                                    ->schema([
                                        Toggle::make('active')->required(),
                                    ]),
                            ]),
                        DateTimePicker::make('creationDate'), // Moved outside the grid
                        FileUpload::make('image')->image(),
                    ]),

                Section::make('Contact Information')
                    ->description('Provide the contact details for the academic owner.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('email')->label('Email address')->email()->default(null),
                                TextInput::make('phone')->tel()->default(null),
                                TextInput::make('web')->default(null),
                            ]),
                    ]),

                Section::make('Settings')
                    ->description('Configure settings for the academic owner.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('password')->password()->default(null),
                                TextInput::make('commission')->numeric()->default(10),
                            ]),
                    ]),
            ]);
    }
}