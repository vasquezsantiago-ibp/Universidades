<?php

namespace App\Filament\Admin\Resources\Aspirantes\Pages;

use App\Filament\Admin\Resources\Aspirantes\AspiranteResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAspirante extends EditRecord
{
    protected static string $resource = AspiranteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
