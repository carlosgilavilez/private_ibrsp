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
<div class="guest">
    <aside class="guest-brand">
        <a href="https://reformadasp.org/"><img class="brand-logo" src="{{ asset('images/logo-ibrsp.png') }}" alt="Igreja Batista Reformada de São Paulo"></a>
        <div><span class="brand-caption">Comunhão · Palavra · Oração</span><h2 style="margin-top:22px">Caminhamos juntos,<br>firmados na mesma fé.</h2><p>Um espaço da nossa igreja para compartilhar a vida, crescer no conhecimento da Palavra e cuidar uns dos outros em oração.</p></div>
        <p class="brand-footer">Soli Deo Gloria</p>
    </aside>
    <main class="guest-content">{{ $slot }}</main>
</div>
</body>
</html>
