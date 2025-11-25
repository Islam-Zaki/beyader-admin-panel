<?php

namespace App\Filament\Resources\Reviews;

use App\Filament\Resources\Reviews\Pages\CreateReview;
use App\Filament\Resources\Reviews\Pages\EditReview;
use App\Filament\Resources\Reviews\Pages\ListReviews;
use App\Filament\Resources\Reviews\Pages\ViewReview;
use App\Filament\Resources\Reviews\Schemas\ReviewForm;
use App\Filament\Resources\Reviews\Schemas\ReviewInfolist;
use App\Filament\Resources\Reviews\Tables\ReviewsTable;
use App\Models\Review;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;
use Illuminate\Database\Eloquent\Builder;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;
    
    protected static string | UnitEnum | null $navigationGroup = 'Courses';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'id';

    public static function form(Schema $schema): Schema
    {
        return ReviewForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ReviewInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReviewsTable::configure($table);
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
            'index' => ListReviews::route('/'),
            'create' => CreateReview::route('/create'),
            'view' => ViewReview::route('/{record}'),
            'edit' => EditReview::route('/{record}/edit'),
        ];
    }
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        // 1. Basic Permission Check
        if (!$user->can('ViewAny:Review')) {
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
        // Review -> Course -> AcademicLevel -> Academic
        return parent::getEloquentQuery()
            ->whereHas('course.academicLevel.academic', function (Builder $query) use ($user) {
                // Check the exact owner ID column on the final 'academics' table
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
