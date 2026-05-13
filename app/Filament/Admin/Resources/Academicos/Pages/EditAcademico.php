<?php

namespace App\Filament\Admin\Resources\Academicos\Pages;

use App\Filament\Admin\Resources\Academicos\AcademicoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAcademico extends EditRecord
{
    protected static string $resource = AcademicoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
