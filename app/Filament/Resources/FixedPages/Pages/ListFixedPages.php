<?php

namespace App\Filament\Resources\FixedPages\Pages;

use App\Filament\Resources\FixedPages\FixedPageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFixedPages extends ListRecords
{
    protected static string $resource = FixedPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
