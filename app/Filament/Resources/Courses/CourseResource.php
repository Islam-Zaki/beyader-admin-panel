<?php

namespace App\Filament\Resources\Courses;

use App\Filament\Resources\Courses\Pages\CreateCourse;
use App\Filament\Resources\Courses\Pages\EditCourse;
use App\Filament\Resources\Courses\Pages\ListCourses;
use App\Filament\Resources\Courses\Pages\ViewCourse;
use App\Filament\Resources\Courses\Schemas\CourseForm;
use App\Filament\Resources\Courses\Schemas\CourseInfolist;
use App\Filament\Resources\Courses\Tables\CoursesTable;
use App\Models\Course;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\Courses\RelationManagers\CourseLessonsRelationManager;
use App\Filament\Resources\Courses\RelationManagers\ReviewsRelationManager;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder; 
use App\Filament\Resources\Courses\Pages\ViewCourseLessons; // Corrected import location
use App\Filament\Resources\Courses\Pages\ViewCourseReviews;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string | UnitEnum | null $navigationGroup = 'Courses';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'titleEn';

    public static function form(Schema $schema): Schema
    {
        return CourseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CourseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoursesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }


    public static function getPages(): array
    {
        return [
            'index' => ListCourses::route('/'),
            'create' => CreateCourse::route('/create'),
            'view' => ViewCourse::route('/{record}'),
            'edit' => EditCourse::route('/{record}/edit'),
            'lessons' => ViewCourseLessons::route('/{record}/lessons'),
            'reviews' => ViewCourseReviews::route('/{record}/reviews'), // Add this line
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        // 1. If basic permission is missing, return an impossible query
        if (!$user->can('ViewAny:Course')) {
            return parent::getEloquentQuery()->whereRaw('1 = 0'); 
        }

        // 2. SCENARIO: Global Manager (academic_owner_id is null/0)
        if (!$user->academic_owner_id) {
            // Return the full query, showing ALL records
            return parent::getEloquentQuery();
        }

        // 3. SCENARIO: Specific Owner Manager
        // Use whereHas to trace the ownership: Course -> AcademicLevel -> Academic (where the ID lives)
        return parent::getEloquentQuery()
            ->whereHas('academicLevel.academic', function (Builder $query) use ($user) {
                // Check the top-level Academic record for the correct owner ID
                $query->where('academicOwnerId', $user->academic_owner_id);
            });
    }

    // public static function canViewAny(): bool
    // {
    //     return auth()->user()->hasPrivilege('Courses', 'read');
    // }

    // public static function canCreate(): bool
    // {
    //     return auth()->user()->hasPrivilege('Courses', 'edit');
    // }

    // public static function canEdit(Model $record): bool
    // {
    //     return auth()->user()->hasPrivilege('Courses', 'edit');
    // }

    // public static function canDelete(Model $record): bool
    // {
    //     return auth()->user()->hasPrivilege('Courses', 'delete');
    // }
}