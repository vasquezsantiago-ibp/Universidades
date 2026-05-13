<?php

namespace App\Filament\Admin\Resources\Aspirantes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AspiranteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre_completo')
                    ->required(),
                TextInput::make('correo'),
                Textarea::make('pregunta')
                    ->columnSpanFull(),
                TextInput::make('respuesta'),
                TextInput::make('telefono')
                    ->tel(),
                TextInput::make('contacto'),
            ]);
    }
}
