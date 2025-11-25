<?php

namespace App\Filament\Resources\AcademicSubscriptions\Pages;

use App\Filament\Resources\AcademicSubscriptions\AcademicSubscriptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicSubscriptions extends ListRecords
{
    protected static string $resource = AcademicSubscriptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
