<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AlmaTrack S.R.L.</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen font-sans antialiased">

    <div class="text-center p-8 bg-white rounded-lg shadow-md max-w-md">
        <h1 class="text-2xl font-bold text-purple-900 mb-2">🚚 AlmaTrack S.R.L.</h1>
        <p class="text-sm text-gray-600 mb-6">Sistema de Gestión de Productividad y Organización Académica.</p>
        
        <div class="space-y-3">
            <a href="{{ url('/products') }}" class="block w-full bg-purple-700 hover:bg-purple-800 text-white text-sm font-semibold py-2 px-4 rounded transition-colors">
                Ir al Módulo de Productos
            </a>
        </div>
    </div>

</body>
</html>