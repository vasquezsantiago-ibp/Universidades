@extends('layout.app')
@section('content')
@php
use Illuminate\Support\Facades\Storage;
@endphp

<section class="relative w-full h-screen">

    <!-- Imagen -->
    <img 
        src="{{ asset('carreras.jpg') }}" 
        alt="Carreras"
        class="w-full h-full object-cover"
    >

    <!-- Capa oscura -->
    <div class="absolute inset-0 bg-black/50"></div>

    <!-- Texto centrado -->
    <div class="absolute inset-0 flex items-center justify-center">
        <div class="text-center text-white px-4">
            <h1 class="text-5xl font-bold mb-4">
                Encuentra tu carrera ideal
            </h1>

            <p class="text-lg">
                Explora las mejores opciones académicas y descubre tu futuro profesional.
            </p>
        </div>
    </div>

</section>

<!-- Sección de título y párrafo -->
<section class="flex justify-center py-16">

    <div class="max-w-6xl mx-auto px-8">

        <h2 class="text-3xl font-bold mb-6 w-full">
            Carreras destacadas
        </h2>

        <p class="mb-4">
            Esta sección te permite conocer distintas carreras disponibles, sus características y áreas de desarrollo profesional.
        </p>

        <p>
            Compara opciones y encuentra la carrera que mejor se adapte a tus intereses, habilidades y metas.
        </p>

    </div>

</section>

<!-- Sección de carreras -->
<section class="w-full py-6 px-16 flex justify-center">

    <div class="grid grid-cols-2 gap-10">

        @foreach($carreras as $carrera)

        <div class="bg-white rounded-xl shadow-xl w-[420px] h-full flex flex-col">

            <img src="{{ Storage::url($carrera->imagen) }}"
                 class="w-full h-64 object-cover rounded-t-xl">

            <div class="p-6 text-center">

                <h3 class="text-xl font-semibold mb-4 min-h-[60px]">
                    {{ $carrera->nombre }}
                </h3>

                <a href="{{ route('carrera.show', $carrera) }}"
                   class="block w-full text-center bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition">
                   Más detalles
                </a>

            </div>
        </div>

        @endforeach

    </div>

</section>

@endsection