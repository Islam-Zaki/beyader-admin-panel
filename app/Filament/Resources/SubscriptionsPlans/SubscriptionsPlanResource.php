<?php

namespace App\Filament\Resources\SubscriptionsPlans;

use App\Filament\Resources\SubscriptionsPlans\Pages\CreateSubscriptionsPlan;
use App\Filament\Resources\SubscriptionsPlans\Pages\EditSubscriptionsPlan;
use App\Filament\Resources\SubscriptionsPlans\Pages\ListSubscriptionsPlans;
use App\Filament\Resources\SubscriptionsPlans\Pages\ViewSubscriptionsPlan;
use App\Filament\Resources\SubscriptionsPlans\Schemas\SubscriptionsPlanForm;
use App\Filament\Resources\SubscriptionsPlans\Schemas\SubscriptionsPlanInfolist;
use App\Filament\Resources\SubscriptionsPlans\Tables\SubscriptionsPlansTable;
use App\Models\SubscriptionsPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SubscriptionsPlanResource extends Resource
{

    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    protected static ?string $model = SubscriptionsPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'titleEn';

    public static function form(Schema $schema): Schema
    {
        return SubscriptionsPlanForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SubscriptionsPlanInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubscriptionsPlansTable::configure($table);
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
            'index' => ListSubscriptionsPlans::route('/'),
            'create' => CreateSubscriptionsPlan::route('/create'),
            'view' => ViewSubscriptionsPlan::route('/{record}'),
            'edit' => EditSubscriptionsPlan::route('/{record}/edit'),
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
