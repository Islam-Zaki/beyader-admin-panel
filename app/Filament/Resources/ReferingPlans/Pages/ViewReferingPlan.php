<?php

namespace App\Filament\Resources\ReferingPlans\Pages;

use App\Filament\Resources\ReferingPlans\ReferingPlanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewReferingPlan extends ViewRecord
{
    protected static string $resource = ReferingPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
