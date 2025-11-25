<?php

namespace App\Filament\Resources\ReferingPlans\Pages;

use App\Filament\Resources\ReferingPlans\ReferingPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReferingPlans extends ListRecords
{
    protected static string $resource = ReferingPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
