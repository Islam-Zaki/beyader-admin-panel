<?php

namespace App\Filament\Resources\AcademicOwners\Pages;

use App\Filament\Resources\AcademicOwners\AcademicOwnerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicOwners extends ListRecords
{
    protected static string $resource = AcademicOwnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
