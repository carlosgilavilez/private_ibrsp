<nav class="portal-nav" aria-label="Navegação principal">
    @foreach ([['dashboard','home','Início'], ['announcements.index','bell','Comunicados'], ['membros.index','users','Diretório'], ['forms.index','file','Formulários'], ['files.index','book','Biblioteca']] as [$target, $icon, $label])
        <a href="{{ route($target) }}" @if(request()->routeIs($target === 'dashboard' ? 'dashboard' : explode('.', $target)[0].'.*') || ($target === 'forms.index' && request()->routeIs('prayers.*'))) aria-current="page" @endif><x-icon :name="$icon"/>{{ $label }}</a>
    @endforeach
    @if(auth()->user()->isAdministrator())
        <a href="{{ route('users.index') }}" @if(request()->routeIs('users.*')) aria-current="page" @endif><x-icon name="lock"/>Usuários e acessos</a>
    @endif
</nav>
