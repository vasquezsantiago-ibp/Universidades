@extends('layout.app')
@section('content')
@php
use Illuminate\Support\Facades\Storage;
@endphp

<section class="relative w-full h-screen">

    <!-- Imagen -->
    <img 
        src="{{ asset('universidad.jpg') }}" 
        alt="Universidad"
        class="w-full h-full object-cover"
    >

    <!-- Capa oscura -->
    <div class="absolute inset-0 bg-black/50"></div>

    <!-- Texto centrado -->
    <div class="absolute inset-0 flex items-center justify-center">
        <div class="text-center text-white px-4">
            <h1 class="text-5xl font-bold mb-4">
                Encuentra tu universidad ideal
            </h1>

            <p class="text-lg">
                Explora las mejores opciones académicas y descubre tu futuro profesional.
            </p>
        </div>
    </div>

</section>

<!--Sección de titulo y parrafo-->
<section class="flex justify-center py-16">

    <div class="max-w-6xl mx-auto px-8">

        <h2 class="text-3xl font-bold mb-6 w-full">
            Universidades destacadas
        </h2>

        <p class="mb-4">
            Esta página web tiene como objetivo principal brindar información clara, organizada y accesible a estudiantes preuniversitarios que se encuentran en el proceso de elegir su futuro académico. Sabemos que esta etapa implica tomar decisiones importantes, por lo que el propósito de este sitio es facilitar el acceso a datos relevantes sobre universidades, carreras y opciones educativas disponibles.
        </p>

        <p>
            A través de esta plataforma, los estudiantes podrán explorar distintas instituciones, conocer características generales de cada una y comparar alternativas que se ajusten a sus intereses y metas personales. La intención es ofrecer una herramienta informativa que ayude a tomar decisiones más seguras y fundamentadas sobre su formación profesional.
        </p>

    </div>

</section>

</section>
 <!--Sección de universidades-->
 <section class="w-full py-6 px-16 flex justify-center">

    <div class="grid grid-cols-2 gap-10">

        @foreach($universidades as $universidad)

        <div class="bg-white rounded-xl shadow-xl w-[420px] h-full flex flex-col">

            <img src="{{ Storage::url($universidad->imagen) }}"
                 class="w-full h-64 object-cover rounded-t-xl">

            <div class="p-6 text-center">

                <h3 class="text-xl font-semibold mb-4 min-h-[60px]">
                    {{ $universidad->nombre }}
                </h3>

                <a href="{{ route('universidad.show', $universidad) }}"
   class="block w-full text-center bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition">
   Más detalles
</a>
                </a>

            </div>
        </div>

        @endforeach

    </div>

</section>
@endsection
