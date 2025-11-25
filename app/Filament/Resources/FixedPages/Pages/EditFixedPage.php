<?php

namespace App\Filament\Resources\FixedPages\Pages;

use App\Filament\Resources\FixedPages\FixedPageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFixedPage extends EditRecord
{
    protected static string $resource = FixedPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
