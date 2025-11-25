<?php

namespace App\Filament\Resources\SubscriptionsPlans\Pages;

use App\Filament\Resources\SubscriptionsPlans\SubscriptionsPlanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSubscriptionsPlan extends EditRecord
{
    protected static string $resource = SubscriptionsPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
