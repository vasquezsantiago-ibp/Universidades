<?php

namespace App\Filament\Admin\Resources\Carreras\Pages;

use App\Filament\Admin\Resources\Carreras\CarreraResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCarreras extends ListRecords
{
    protected static string $resource = CarreraResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
