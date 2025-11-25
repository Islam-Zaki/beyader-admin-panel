<?php

namespace App\Filament\Resources\AcademicOwners\Pages;

use App\Filament\Resources\AcademicOwners\AcademicOwnerResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAcademicOwner extends EditRecord
{
    protected static string $resource = AcademicOwnerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
