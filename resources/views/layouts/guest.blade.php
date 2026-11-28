<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('images/icono.jpg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="guest guest-minimal">
    <main class="guest-content">
        <a class="entry-brand" href="https://reformadasp.org/"><img src="{{ asset('images/logo-ibrsp.png') }}" alt="Igreja Batista Reformada de São Paulo"></a>
        {{ $slot }}
    </main>
</div>
</body>
</html>
