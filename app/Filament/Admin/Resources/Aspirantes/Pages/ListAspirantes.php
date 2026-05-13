<?php

namespace App\Filament\Admin\Resources\Aspirantes\Pages;

use App\Filament\Admin\Resources\Aspirantes\AspiranteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAspirantes extends ListRecords
{
    protected static string $resource = AspiranteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
