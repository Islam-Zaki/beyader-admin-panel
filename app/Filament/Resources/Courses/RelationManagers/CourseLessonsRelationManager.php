<?php

namespace App\Filament\Resources\Courses\RelationManagers;

use App\Filament\Resources\CourseLessons\CourseLessonResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class CourseLessonsRelationManager extends RelationManager
{
    protected static string $relationship = 'courseLessons';

    protected static ?string $relatedResource = CourseLessonResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
