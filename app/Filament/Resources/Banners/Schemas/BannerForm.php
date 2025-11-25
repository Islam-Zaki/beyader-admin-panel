<?php

namespace App\Filament\Resources\Banners\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BannerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('General Information')
                    ->description('Provide the basic details for the banner.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')->default(null),
                                TextInput::make('displayOrder')->numeric()->default(10000),
                                Toggle::make('type'),
                                Toggle::make('size'),
                                Toggle::make('active'),
                            ]),
                    ]),

                Section::make('Details')
                    ->description('Provide the details for the banner link.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('page')->numeric()->default(0),
                                TextInput::make('detailsPage')->default(null),
                                TextInput::make('detailsId')->numeric()->default(null),
                                TextInput::make('url')->url()->default(null),
                            ]),
                    ]),

                Section::make('Images')
                    ->description('Upload images for the banner.')
                    ->schema([
                        FileUpload::make('image')->image(),
                        FileUpload::make('bigImage')->image(),
                    ]),

                Section::make('Analytics & Scheduling')
                    ->description('Configure analytics and scheduling for the banner.')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('views')->numeric()->default(0),
                                DateTimePicker::make('startDate'),
                                DateTimePicker::make('endDate'),
                            ]),
                    ]),
            ]);
    }
}
