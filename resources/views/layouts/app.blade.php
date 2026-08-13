<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-ibrsp-light">
            <!-- Header con gradiente extendido y glassmorphism -->
            <header class="sticky top-0 z-50 w-full bg-gradient-to-r from-[#000B18]/95 via-[#00192D]/90 via-65% to-[#003459]/80 backdrop-blur-md border-b border-white/10 shadow-sm transition-all">
                <div class="max-w-7xl mx-auto">
                    <div class="flex items-center justify-between px-6 py-4">
                        <!-- Lado Izquierdo: Logo y Nombre -->
                        <div class="flex items-center">
                            <a href="{{ route('dashboard') }}" class="flex-shrink-0 flex items-center space-x-3">
                                <!-- Placeholder para el logo -->
                                <div class="h-12 w-12 bg-ibrsp-slate rounded-full flex items-center justify-center">
                                    <span class="text-white font-serif text-lg">I</span>
                                </div>
                                <div>
                                    <p class="text-white font-bold text-lg leading-tight">IBRSP</p>
                                    <p class="text-ibrsp-badge text-xs leading-tight">Área Restrita</p>
                                </div>
                            </a>
                        </div>

                        <!-- Lado Derecho: Botones y Avatar -->
                        <div class="flex items-center space-x-4">
                            <!-- Botón Início -->
                            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-full text-sm font-medium transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                </svg>
                                Início
                            </a>

                            <a href="{{ route('membros.index') }}" class="hidden sm:flex items-center px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-full text-sm font-medium transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-1a4 4 0 00-5-3.87M17 20H7m10 0v-1c0-.94-.33-1.8-.88-2.47M7 20H2v-1a4 4 0 015-3.87M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                Diretório
                            </a>

                            <!-- Avatar del Usuario -->
                            <div class="h-10 w-10 bg-ibrsp-slate rounded-full flex items-center justify-center border-2 border-white/20">
                                <span class="text-white font-semibold">
                                    {{-- Obtiene las iniciales del usuario --}}
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-sm">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
