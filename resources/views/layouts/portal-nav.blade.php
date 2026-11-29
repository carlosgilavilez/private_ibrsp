<nav class="portal-nav" aria-label="Navegação principal">
    @foreach ([['dashboard','home','Início'], ['wall.index','wall','Mural'], ['calendar.index','calendar','Calendário'], ['membros.index','users','Diretório'], ['prayers.index','heart','Orações'], ['forms.index','file','Participação em atividades'], ['files.index','book','Biblioteca']] as [$target, $icon, $label])
        <a href="{{ route($target) }}" @if(request()->routeIs($target === 'dashboard' ? 'dashboard' : explode('.', $target)[0].'.*')) aria-current="page" @endif><x-icon :name="$icon"/>{{ $label }}</a>
    @endforeach
    @if(auth()->user()->isAdministrator())
        <a href="{{ route('users.index') }}" @if(request()->routeIs('users.*')) aria-current="page" @endif><x-icon name="lock"/>Usuários e acessos</a>
    @endif
</nav>
