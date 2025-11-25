<?php

namespace App\Filament\Resources\AcademicOwners;

use App\Filament\Resources\AcademicOwners\Pages\CreateAcademicOwner;
use App\Filament\Resources\AcademicOwners\Pages\EditAcademicOwner;
use App\Filament\Resources\AcademicOwners\Pages\ListAcademicOwners;
use App\Filament\Resources\AcademicOwners\Pages\ViewAcademicOwner;
use App\Filament\Resources\AcademicOwners\Schemas\AcademicOwnerForm;
use App\Filament\Resources\AcademicOwners\Schemas\AcademicOwnerInfolist;
use App\Filament\Resources\AcademicOwners\Tables\AcademicOwnersTable;
use App\Models\AcademicOwner;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;
use Illuminate\Database\Eloquent\Model;

class AcademicOwnerResource extends Resource
{
    protected static ?string $model = AcademicOwner::class;

    protected static string | UnitEnum | null $navigationGroup = 'Academics';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nameEn';

    public static function form(Schema $schema): Schema
    {
        return AcademicOwnerForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicOwnerInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicOwnersTable::configure($table);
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
            'index' => ListAcademicOwners::route('/'),
            'create' => CreateAcademicOwner::route('/create'),
            'view' => ViewAcademicOwner::route('/{record}'),
            'edit' => EditAcademicOwner::route('/{record}/edit'),
        ];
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
