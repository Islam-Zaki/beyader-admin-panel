<?php

namespace App\Filament\Resources\SubscriptionsPlans\Pages;

use App\Filament\Resources\SubscriptionsPlans\SubscriptionsPlanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSubscriptionsPlan extends ViewRecord
{
    protected static string $resource = SubscriptionsPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
