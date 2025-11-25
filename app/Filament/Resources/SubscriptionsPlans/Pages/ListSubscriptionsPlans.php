<?php

namespace App\Filament\Resources\SubscriptionsPlans\Pages;

use App\Filament\Resources\SubscriptionsPlans\SubscriptionsPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSubscriptionsPlans extends ListRecords
{
    protected static string $resource = SubscriptionsPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
