<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Administração</p><h1>Usuários e acessos</h1><p class="muted">Gerencie as contas e os perfis de acesso da comunidade.</p></div><a class="btn btn-primary" href="{{ route('users.create') }}"><x-icon name="plus"/>Adicionar usuário</a></div>
    <div class="member-grid">
        @foreach($users as $user)
            <article class="member-card"><div class="member-head"><span class="avatar">{{ mb_substr($user->name,0,1) }}</span><h3>{{ $user->name }}</h3></div><p class="muted" style="overflow-wrap:anywhere">{{ $user->email }}</p><p class="help">{{ $user->roles->pluck('name')->join(' · ') ?: 'Perfil não atribuído' }}</p><div class="card-actions"><a class="btn" href="{{ route('users.edit',$user) }}">Editar acesso</a>
                @if($user->id!==auth()->id())
                    <form method="POST" action="{{ route('users.destroy',$user) }}">
@csrf @method('DELETE')<button class="btn btn-danger">Desativar conta</button></form>
                @endif
            </div></article>
        @endforeach
    </div><div class="pagination">{{ $users->links() }}</div>
</x-app-layout>
