<?php

namespace App\Filament\Admin\Resources\Academicos\Pages;

use App\Filament\Admin\Resources\Academicos\AcademicoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicos extends ListRecords
{
    protected static string $resource = AcademicoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
