<?php

namespace App\Filament\Resources\AppSubscriptions\Pages;

use App\Filament\Resources\AppSubscriptions\AppSubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAppSubscriptions extends ListRecords
{
    protected static string $resource = AppSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
