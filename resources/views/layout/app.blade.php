<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Plataforma Universitaria - Swag Vasquez</title>
</head>
<body class="bg-gray-100 text-gray-800 flex flex-col min-h-screen">
  <!--Encabezado-->
   <header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="logo.jpg" alt="Logo" class="h-10 w-10 object-contain">
            <h1 class="text-xl font-bold text-indigo-700">
                Mi Sitio Web
            </h1>
        </div>
    
        <nav class="space-x-6 text-sm font-medium">
          <a href="{{ url('/')}}" class="text-gray-600 hover:text-indigo-600">Inicio</a>
          <a href="{{ url('/carrera') }}" class="text-gray-600 hover:text-indigo-600">Carreras</a>
          <a href="#" class="text-gray-600 hover:text-indigo-600">Preguntas frecuentes</a>
          <a href="{{ url('/contacto') }}" class="text-gray-600 hover:text-indigo-600">Contacto</a>
        </nav>
    </div>
  </header> 
 <!--Contenido Principal-->
  <main class="flex-1">     
             @yield('content')
    </main>
<!--Pie de página-->
  <footer class="bg-gray-900 text-gray-300">
    <div class="max-w-7x1 mx-auto px-6 py-6 text-sm text-center space-y-1">
        <p><strong>Nombre:</strong> Swag Vasquez</p>
        <p><strong>Grupo:</strong> 6°D</p>
        <p><strong>Núm. de lista:</strong> 29</p>
        <p><strong>Materia:</strong> Páginas Web</p>
    </div>
  </footer>
</body>
</html>
     
    