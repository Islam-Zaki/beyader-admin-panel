<?php

namespace App\Filament\Resources\AcademicLevels;

use App\Filament\Resources\AcademicLevels\Pages\CreateAcademicLevel;
use App\Filament\Resources\AcademicLevels\Pages\EditAcademicLevel;
use App\Filament\Resources\AcademicLevels\Pages\ListAcademicLevels;
use App\Filament\Resources\AcademicLevels\Pages\ViewAcademicLevel;
use App\Filament\Resources\AcademicLevels\Schemas\AcademicLevelForm;
use App\Filament\Resources\AcademicLevels\Schemas\AcademicLevelInfolist;
use App\Filament\Resources\AcademicLevels\Tables\AcademicLevelsTable;
use App\Models\AcademicLevel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\AcademicLevels\RelationManagers\CoursesRelationManager;
use UnitEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\AcademicLevels\Pages\ViewLevelCourses; // Corrected import location

class AcademicLevelResource extends Resource
{
    protected static ?string $model = AcademicLevel::class;

    protected static string | UnitEnum | null $navigationGroup = 'Academics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'academicId';

    public static function form(Schema $schema): Schema
    {
        return AcademicLevelForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicLevelInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicLevelsTable::configure($table);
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
            'index' => ListAcademicLevels::route('/'),
            'create' => CreateAcademicLevel::route('/create'),
            'view' => ViewAcademicLevel::route('/{record}'),
            'edit' => EditAcademicLevel::route('/{record}/edit'),
            'courses' => ViewLevelCourses::route('/{record}/courses'),
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        // 1. Basic Permission Check
        if (!$user->can('ViewAny:AcademicLevel')) {
            return parent::getEloquentQuery()->whereRaw('1 = 0'); 
        }

        // 2. SCENARIO: Global Manager
        if (!$user->academic_owner_id) {
            return parent::getEloquentQuery();
        }

        // 3. SCENARIO: Specific Owner Manager
        return parent::getEloquentQuery()
            // Scope directly to the 'academic' relationship and check the owner ID
            ->whereHas('academic', function (Builder $query) use ($user) {
                $query->where('academicOwnerId', $user->academic_owner_id);
            });
    }

    //     public static function canViewAny(): bool
    // {
    //     return auth()->user()->hasPrivilege('Academics', 'read');
    // }

    // public static function canCreate(): bool
    // {
    //     return auth()->user()->hasPrivilege('Academics', 'edit');
    // }

    // public static function canEdit(Model $record): bool
    // {
    //     return auth()->user()->hasPrivilege('Academics', 'edit');
    // }

    // public static function canDelete(Model $record): bool
    // {
    //     return auth()->user()->hasPrivilege('Academics', 'delete');
    // }
}