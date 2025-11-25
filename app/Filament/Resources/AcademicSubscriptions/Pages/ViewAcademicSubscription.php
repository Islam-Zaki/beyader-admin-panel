<?php

namespace App\Filament\Resources\AcademicSubscriptions\Pages;

use App\Filament\Resources\AcademicSubscriptions\AcademicSubscriptionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAcademicSubscription extends ViewRecord
{
    protected static string $resource = AcademicSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
