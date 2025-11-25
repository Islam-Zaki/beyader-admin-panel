<?php

namespace App\Filament\Resources\AppSubscriptions\Pages;

use App\Filament\Resources\AppSubscriptions\AppSubscriptionResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAppSubscription extends EditRecord
{
    protected static string $resource = AppSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
