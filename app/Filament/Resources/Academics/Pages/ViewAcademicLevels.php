<?php

namespace App\Filament\Resources\Academics\Pages;

use App\Filament\Resources\AcademicLevels\AcademicLevelResource;
use App\Filament\Resources\Academics\AcademicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;

class ViewAcademicLevels extends ManageRelatedRecords
{
    protected static string $resource = AcademicResource::class;

    protected static string $relationship = 'academicLevels';

    protected static ?string $relatedResource = AcademicLevelResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
