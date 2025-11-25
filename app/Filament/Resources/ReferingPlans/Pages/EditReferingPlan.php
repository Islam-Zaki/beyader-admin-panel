<?php

namespace App\Filament\Resources\ReferingPlans\Pages;

use App\Filament\Resources\ReferingPlans\ReferingPlanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditReferingPlan extends EditRecord
{
    protected static string $resource = ReferingPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
