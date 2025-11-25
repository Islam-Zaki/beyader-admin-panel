<?php

namespace App\Filament\Resources\Courses\Pages;

use App\Filament\Resources\CourseLessons\CourseLessonResource;
use App\Filament\Resources\Courses\CourseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;

class ViewCourseLessons extends ManageRelatedRecords
{
    protected static string $resource = CourseResource::class;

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
