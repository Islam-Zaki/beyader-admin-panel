<?php

namespace App\Filament\Resources\ReferingPlans;

use App\Filament\Resources\ReferingPlans\Pages\CreateReferingPlan;
use App\Filament\Resources\ReferingPlans\Pages\EditReferingPlan;
use App\Filament\Resources\ReferingPlans\Pages\ListReferingPlans;
use App\Filament\Resources\ReferingPlans\Pages\ViewReferingPlan;
use App\Filament\Resources\ReferingPlans\Schemas\ReferingPlanForm;
use App\Filament\Resources\ReferingPlans\Schemas\ReferingPlanInfolist;
use App\Filament\Resources\ReferingPlans\Tables\ReferingPlansTable;
use App\Models\ReferingPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ReferingPlanResource extends Resource
{

    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    protected static ?string $model = ReferingPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'TitleEn';

    public static function form(Schema $schema): Schema
    {
        return ReferingPlanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ReferingPlanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReferingPlansTable::configure($table);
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
            'index' => ListReferingPlans::route('/'),
            'create' => CreateReferingPlan::route('/create'),
            'view' => ViewReferingPlan::route('/{record}'),
            'edit' => EditReferingPlan::route('/{record}/edit'),
        ];
    }

    // public static function canViewAny(): bool
    // {
    //     return auth()->user()->hasPrivilege('Settings', 'read');
    // }

    // public static function canCreate(): bool
    // {
    //     return auth()->user()->hasPrivilege('Settings', 'edit');
    // }

    // public static function canEdit(Model $record): bool
    // {
    //     return auth()->user()->hasPrivilege('Settings', 'edit');
    // }

    // public static function canDelete(Model $record): bool
    // {
    //     return auth()->user()->hasPrivilege('Settings', 'delete');
    // }
}
