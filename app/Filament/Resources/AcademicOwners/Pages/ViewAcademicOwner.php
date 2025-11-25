<?php

namespace App\Filament\Resources\AcademicOwners\Pages;

use App\Filament\Resources\AcademicOwners\AcademicOwnerResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAcademicOwner extends ViewRecord
{
    protected static string $resource = AcademicOwnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
