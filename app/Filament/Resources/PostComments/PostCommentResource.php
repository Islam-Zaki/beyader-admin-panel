<?php

namespace App\Filament\Resources\PostComments;

use App\Filament\Resources\PostComments\Pages\CreatePostComment;
use App\Filament\Resources\PostComments\Pages\EditPostComment;
use App\Filament\Resources\PostComments\Pages\ListPostComments;
use App\Filament\Resources\PostComments\Pages\ViewPostComment;
use App\Filament\Resources\PostComments\Schemas\PostCommentForm;
use App\Filament\Resources\PostComments\Schemas\PostCommentInfolist;
use App\Filament\Resources\PostComments\Tables\PostCommentsTable;
use App\Models\PostComment;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class PostCommentResource extends Resource
{
    protected static ?string $model = PostComment::class;

    protected static string | UnitEnum | null $navigationGroup = 'Posts';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'postId';

    public static function form(Schema $schema): Schema
    {
        return PostCommentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PostCommentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostCommentsTable::configure($table);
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
            'index' => ListPostComments::route('/'),
            'create' => CreatePostComment::route('/create'),
            'view' => ViewPostComment::route('/{record}'),
            'edit' => EditPostComment::route('/{record}/edit'),
        ];
    }

    // public static function canViewAny(): bool
    // {
    //     return auth()->user()->hasPrivilege('Posts', 'read');
    // }

    // public static function canCreate(): bool
    // {
    //     return auth()->user()->hasPrivilege('Posts', 'edit');
    // }

    // public static function canEdit(Model $record): bool
    // {
    //     return auth()->user()->hasPrivilege('Posts', 'edit');
    // }

    // public static function canDelete(Model $record): bool
    // {
    //     return auth()->user()->hasPrivilege('Posts', 'delete');
    // }
}
