<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    protected $fillable =[
        'nombre',
        'imagen',
        'descripcion',
        'perfil_ingreso',
        'perfil_egreso',
        'contacto',
    ];
    
    //Una carrera puede impartirse en muchas universidades
    public function universidades()
    {
        return $this->belongsToMany(
            Universidad::class,      // modelo relacionado
            'universidad_carreras',  // tabla pivote
            'carrera_id',            // llave de este modelo
            'universidad_id'         // llave del otro modelo
        );
    }
}
