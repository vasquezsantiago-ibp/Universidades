<?php

use Illuminate\Support\Facades\Route;
use App\Models\Universidad;
use App\Models\Carrera;
use App\Models\Aspirante;
use Illuminate\Http\Request;

//Layout
Route::get('/app', function () {
    return view('layout.app');
});

//Vista principal
Route::get('/', function () {
    return view('universidad');
});

//Ruta para Universidades
Route::get('/', function () {
    $universidades = Universidad::latest()->get();
    return view('universidad', compact('universidades'));
});

//Ruta para Universidad-detalle
Route::get('/universidades/{universidad}', function (Universidad $universidad) {
    $universidad->load('carreras');
    return view('universidad-detalle', compact('universidad'));
})->name('universidad.show');

// Ruta para Carreras
Route::get('/carreras', function () {
    $carreras = Carrera::latest()->get();
    return view('carrera', compact('carreras'));
});

// Ruta para Carrera-detalle
Route::get('/carreras/{carrera}', function (Carrera $carrera) {
    return view('carrera-detalle', compact('carrera'));
})->name('carrera.show');

// Ruta de Contacto Formulario
Route::get('/contacto', function () {
    return view('contacto');
})->name('contacto');

// Ruta de Contacto para enviar formulario
Route::post('/contacto', function (Request $request) {
    $datos = $request->validate([
        'nombre_completo' => 'required|string|max:255',
        'correo' => 'required|email|max:255',
        'telefono' => 'required|string|max:20',
        'pregunta' => 'required|string|max:1000',
    ]);

    Aspirante::create($datos);

    return redirect()
        ->route('contacto')
        ->with('success', 'Tu pregunta fue enviada correctamente.');
})->name('contacto.envia');