<?php

namespace App\Filament\Resources\CourseLessons;

use App\Filament\Resources\CourseLessons\Pages\CreateCourseLesson;
use App\Filament\Resources\CourseLessons\Pages\EditCourseLesson;
use App\Filament\Resources\CourseLessons\Pages\ListCourseLessons;
use App\Filament\Resources\CourseLessons\Pages\ViewCourseLesson;
use App\Filament\Resources\CourseLessons\Schemas\CourseLessonForm;
use App\Filament\Resources\CourseLessons\Schemas\CourseLessonInfolist;
use App\Filament\Resources\CourseLessons\Tables\CourseLessonsTable;
use App\Models\CourseLesson;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;


class CourseLessonResource extends Resource
{
    protected static ?string $model = CourseLesson::class;

    protected static string | UnitEnum | null $navigationGroup = 'Courses';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'titleEn';

    public static function form(Schema $schema): Schema
    {
        return CourseLessonForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CourseLessonInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CourseLessonsTable::configure($table);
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
            'index' => ListCourseLessons::route('/'),
            'create' => CreateCourseLesson::route('/create'),
            'view' => ViewCourseLesson::route('/{record}'),
            'edit' => EditCourseLesson::route('/{record}/edit'),
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        // 1. Basic Permission Check
        if (!$user->can('ViewAny:CourseLesson')) {
            // Return an impossible query if permission is denied
            return parent::getEloquentQuery()->whereRaw('1 = 0'); 
        }

        // 2. SCENARIO: Global Manager (academic_owner_id is null/0)
        if (!$user->academic_owner_id) {
            // Return the full query, showing ALL records
            return parent::getEloquentQuery();
        }

        // 3. SCENARIO: Specific Owner Manager (academic_owner_id is set)
        
        // Scope the query by tracing the deep relationship path: 
        // CourseLesson -> Course -> AcademicLevel -> Academic (where the acadenicOwnerId lives)
        return parent::getEloquentQuery()
            ->whereHas('course.academicLevel.academic', function (Builder $query) use ($user) {
                // Ensure the column name is the exact name used in the 'academics' table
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
