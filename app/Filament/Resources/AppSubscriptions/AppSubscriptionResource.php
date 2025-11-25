<?php

namespace App\Filament\Resources\AppSubscriptions;

use App\Filament\Resources\AppSubscriptions\Pages\CreateAppSubscription;
use App\Filament\Resources\AppSubscriptions\Pages\EditAppSubscription;
use App\Filament\Resources\AppSubscriptions\Pages\ListAppSubscriptions;
use App\Filament\Resources\AppSubscriptions\Pages\ViewAppSubscription;
use App\Filament\Resources\AppSubscriptions\Schemas\AppSubscriptionForm;
use App\Filament\Resources\AppSubscriptions\Schemas\AppSubscriptionInfolist;
use App\Filament\Resources\AppSubscriptions\Tables\AppSubscriptionsTable;
use App\Models\AppSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;


class AppSubscriptionResource extends Resource
{
    protected static string | UnitEnum | null $navigationGroup = 'Subscriptions';

    public static function getLabel(): ?string
    {
        return 'App Subscription';
    }
    
    protected static ?string $model = Subscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return AppSubscriptionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AppSubscriptionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AppSubscriptionsTable::configure($table);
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
            'index' => ListAppSubscriptions::route('/'),
            'create' => CreateAppSubscription::route('/create'),
            'view' => ViewAppSubscription::route('/{record}'),
            'edit' => EditAppSubscription::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('planId', '>', 0);
    }
}
