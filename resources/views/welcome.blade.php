<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Agencia de Viajes UASLP</title>
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-white text-gray-900 selection:bg-black selection:text-white">
        <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-gray-50">
            <!-- Menú superior derecho -->
            @if (Route::has('login'))
                <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-black">Mi Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-black">Iniciar Sesión</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-black">Registrarse</a>
                        @endif
                    @endauth
                </div>
            @endif

            <!-- Contenido central -->
            <div class="max-w-7xl mx-auto p-6 lg:p-8 text-center">
                <h1 class="text-5xl font-extrabold tracking-tight text-gray-900 mb-4 uppercase">Agencia de Viajes</h1>
                <p class="text-lg text-gray-500 mb-8">Descubre, reserva y viaja al mejor precio.</p>
                
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/login') }}" class="inline-block bg-black text-white px-8 py-3 rounded-md font-semibold hover:bg-gray-800 transition">Ir a mi Panel</a>
                    @else
                        <a href="{{ route('catalogo') }}" class="inline-block bg-black text-white px-8 py-3 rounded-md font-semibold hover:bg-gray-800 transition">Explorar Catálogo</a>
                    @endauth
                @endif
            </div>
        </div>
    </body>
</html>