<?php

namespace App\Filament\Resources\FixedPages;

use App\Filament\Resources\FixedPages\Pages\CreateFixedPage;
use App\Filament\Resources\FixedPages\Pages\EditFixedPage;
use App\Filament\Resources\FixedPages\Pages\ListFixedPages;
use App\Filament\Resources\FixedPages\Schemas\FixedPageForm;
use App\Filament\Resources\FixedPages\Tables\FixedPagesTable;
use App\Models\FixedPage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;


class FixedPageResource extends Resource
{
    protected static ?string $model = FixedPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string | UnitEnum | null $navigationGroup = 'Settings';

    protected static ?string $recordTitleAttribute = 'titleEn';

    public static function form(Schema $schema): Schema
    {
        return FixedPageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FixedPagesTable::configure($table);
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
            'index' => ListFixedPages::route('/'),
            'edit' => EditFixedPage::route('/{record}/edit'),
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
