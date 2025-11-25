<?php

namespace App\Filament\Resources\Academics\RelationManagers;

use App\Filament\Resources\AcademicLevels\AcademicLevelResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class AcademicLevelsRelationManager extends RelationManager
{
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
