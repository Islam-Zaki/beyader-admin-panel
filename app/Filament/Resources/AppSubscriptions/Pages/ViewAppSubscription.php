<?php

namespace App\Filament\Resources\AppSubscriptions\Pages;

use App\Filament\Resources\AppSubscriptions\AppSubscriptionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAppSubscription extends ViewRecord
{
    protected static string $resource = AppSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
