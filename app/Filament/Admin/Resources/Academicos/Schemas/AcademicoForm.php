<?php

namespace App\Filament\Admin\Resources\Academicos\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AcademicoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('materia')
                    ->required(),
                Textarea::make('plan_estudios')
                    ->columnSpanFull(),
                TextInput::make('semestre'),
            ]);
    }
}
