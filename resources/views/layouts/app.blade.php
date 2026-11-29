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
@if(session()->pull('portal_entry', false))
<div class="portal-entry-curtain" data-entry-curtain aria-hidden="true" inert><span></span><span></span></div>
@endif
<a class="skip-link" href="#conteudo">Ir para o conteúdo</a>
<div class="portal-shell">
    <aside class="portal-sidebar">
        <a href="{{ route('dashboard') }}" aria-label="IBRSP · Início"><img class="brand-logo" src="{{ asset('images/logo-ibrsp.png') }}" alt="Igreja Batista Reformada de São Paulo"><span class="brand-caption">Área de membros</span></a>
        @include('layouts.portal-nav')
        <div class="sidebar-foot"><a href="{{ config('ibrsp.website') }}" target="_blank" rel="noopener">Visitar o site da igreja</a><p>Soli Deo Gloria</p></div>
    </aside>
    <div class="portal-main">
        @if(config('ibrsp.demo'))<div class="demo-banner">Ambiente de demonstração · Dados fictícios para conhecer a área de membros</div>
@elseif(config('ibrsp.review'))<div class="demo-banner">Área de membros em preparação · Acesso de revisão</div>
@endif
        <header class="portal-topbar">
            <div class="mobile-topbar">
                <a class="mobile-brand" href="{{ route('dashboard') }}" aria-label="IBRSP · Início"><img class="mobile-logo" src="{{ asset('images/logo-ibrsp.png') }}" alt="IBRSP"></a>
                <div class="mobile-tools">
                    @if(auth()->user()->isAdministrator())
                        <form data-member-view-switch method="POST" action="{{ route('member-view.start') }}">@csrf<input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}"><button class="mobile-mode-switch" type="submit">Ver como membro</button></form>
                    @elseif(auth()->user()->isViewingAsMember())
                        <form data-member-view-switch method="POST" action="{{ route('member-view.stop') }}">@csrf @method('DELETE')<input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}"><button class="mobile-mode-switch mobile-mode-return" type="submit">Voltar à administração</button></form>
                    @endif
                    <details class="mobile-menu">
                        <summary aria-label="Menu principal"><span class="mobile-menu-open"><x-icon name="menu"/></span><span class="mobile-menu-close" aria-hidden="true">×</span></summary>
                        <div class="mobile-menu-panel">
                            @include('layouts.portal-nav')
                            <div class="mobile-account"><span class="avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name,0,1) }}</span><a class="account-name" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="text-link" type="submit">Sair</button></form></div>
                        </div>
                    </details>
                </div>
            </div>
            <span class="topbar-note">Igreja Batista Reformada de São Paulo</span>
            <div class="account desktop-account"><span class="avatar" aria-hidden="true">{{ mb_substr(auth()->user()->name,0,1) }}</span><a class="account-name" href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a><form method="POST" action="{{ route('logout') }}">
@csrf<button class="text-link" type="submit">Sair</button></form>
                @if(auth()->user()->isAdministrator())<form data-member-view-switch class="account-view-switch" method="POST" action="{{ route('member-view.start') }}">@csrf<input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}"><button class="btn" type="submit"><x-icon name="users"/>Ver como membro</button></form>@endif
            </div>
        </header>
        @if(auth()->user()->isViewingAsMember())
            <div class="member-view-banner" role="status"><div><strong>Visualizando como membro</strong><p>Você está usando a área com o acesso de um membro padrão.</p></div><form data-member-view-switch method="POST" action="{{ route('member-view.stop') }}">@csrf @method('DELETE')<input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}"><button class="btn" type="submit">Voltar à administração</button></form></div>
        @endif
        <main id="conteudo" class="page">
            @if(session('status') || session('success'))<div class="flash" role="status">{{ session('status') === 'profile-updated' ? 'Perfil atualizado.' : (session('status') === 'password-updated' ? 'Senha atualizada.' : (session('status') ?? session('success'))) }}</div>
@endif
            @if($errors->any())<div class="error-summary" role="alert"><p>Confira os campos abaixo:</p><ul>
@foreach($errors->all() as $error)<li>{{ $error }}</li>
@endforeach</ul></div>
@endif
            @isset($header)<div class="page-heading">{{ $header }}</div>@endisset
            {{ $slot }}
        </main>
    </div>
</div>
<x-portal-form-dialog/>
</body>
</html>
