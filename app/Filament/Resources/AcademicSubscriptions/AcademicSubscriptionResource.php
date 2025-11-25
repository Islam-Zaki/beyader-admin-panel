<?php

namespace App\Filament\Resources\AcademicSubscriptions;

use App\Filament\Resources\AcademicSubscriptions\Pages\CreateAcademicSubscription;
use App\Filament\Resources\AcademicSubscriptions\Pages\EditAcademicSubscription;
use App\Filament\Resources\AcademicSubscriptions\Pages\ListAcademicSubscriptions;
use App\Filament\Resources\AcademicSubscriptions\Pages\ViewAcademicSubscription;
use App\Filament\Resources\AcademicSubscriptions\Schemas\AcademicSubscriptionForm;
use App\Filament\Resources\AcademicSubscriptions\Schemas\AcademicSubscriptionInfolist;
use App\Filament\Resources\AcademicSubscriptions\Tables\AcademicSubscriptionsTable;
use App\Models\AcademicSubscription;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;


class AcademicSubscriptionResource extends Resource
{
    protected static string | UnitEnum | null $navigationGroup = 'Subscriptions';

    public static function getLabel(): ?string
    {
        return 'Academic Subscription';
    }

    protected static ?string $model = Subscription::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return AcademicSubscriptionForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AcademicSubscriptionInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AcademicSubscriptionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        // Only subscriptions where planId = 0
        return parent::getEloquentQuery()
            ->where('planId', 0);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAcademicSubscriptions::route('/'),
            'create' => CreateAcademicSubscription::route('/create'),
            'view' => ViewAcademicSubscription::route('/{record}'),
            'edit' => EditAcademicSubscription::route('/{record}/edit'),
        ];
    }
}
