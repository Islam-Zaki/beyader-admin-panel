<?php

namespace App\Filament\Resources\Posts\RelationManagers;

use App\Filament\Resources\PostComments\PostCommentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;

class PostCommentsRelationManager extends RelationManager
{
    protected static string $relationship = 'postComments';

    protected static ?string $relatedResource = PostCommentResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->headerActions([
                CreateAction::make(),
            ]);
    }
}
