<?php

namespace App\Filament\Resources\Academics;

use Illuminate\Database\Eloquent\Model;
use App\Filament\Resources\Academics\Pages\CreateAcademic;
use App\Filament\Resources\Academics\Pages\EditAcademic;
use App\Filament\Resources\Academics\Pages\ListAcademics;
use App\Filament\Resources\Academics\Pages\ViewAcademic;
use App\Filament\Resources\Academics\Schemas\AcademicForm;
use App\Filament\Resources\Academics\Schemas\AcademicInfolist;
use App\Filament\Resources\Academics\Tables\AcademicsTable;
use App\Models\Academic;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\Academics\RelationManagers\AcademicLevelsRelationManager;
use UnitEnum;
use App\Filament\Resources\Academics\Pages\ViewAcademicLevels;
use Illuminate\Database\Eloquent\Builder;


class AcademicResource extends Resource
{
    protected static ?string $model = Academic::class;

    protected static string | UnitEnum | null $navigationGroup = 'Academics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nameEn';

    public static function form(Schema $schema): Schema
    {
        return AcademicForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            'academicLevels' => AcademicLevelsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademics::route('/'),
            'create' => CreateAcademic::route('/create'),
            'view' => ViewAcademic::route('/{record}'),
            'edit' => EditAcademic::route('/{record}/edit'),
            'levels' => ViewAcademicLevels::route('/{record}/levels'),
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        // Get the authenticated user (assumed to be Admin)
        $user = auth()->user();

        // 1. Check for basic permission (optional, but good for safety)
        if (!$user->can('ViewAny:Academic')) {
            // Return an impossible query if permission is denied
            return parent::getEloquentQuery()->whereRaw('1 = 0'); 
        }

        // 2. SCENARIO: Global Manager (academic_owner_id is null/0)
        if (!$user->academic_owner_id) {
            // Return the full query, showing ALL records
            return parent::getEloquentQuery();
        }

        // 3. SCENARIO: Specific Owner Manager (academic_owner_id is set)
        // Scope the query to ONLY show records owned by this user's ID
        return parent::getEloquentQuery()
            ->where('academicOwnerId', $user->academic_owner_id);
    }


    // public static function canViewAny(): bool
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
