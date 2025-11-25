<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi App</title>

    <!-- Estilos generales -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Estilos de Livewire -->
    @livewireStyles
</head>
<body>
    <div class="container">
        @yield('content')
    </div>

    <!-- Scripts generales -->
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- Scripts de Livewire -->
    @livewireScripts
</body>
</html>
