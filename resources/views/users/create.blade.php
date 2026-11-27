<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Usuários e acessos</p><h1>{{ isset($user) ? 'Editar acesso' : 'Adicionar usuário' }}</h1></div><a class="btn" href="{{ route('users.index') }}">Voltar aos usuários</a></div>
    <form class="panel form-card form-grid" method="POST" action="{{ isset($user) ? route('users.update',$user) : route('users.store') }}">
        @csrf
        @isset($user) @method('PUT') @endisset
        <div class="field-wrap"><label for="name">Nome</label><input class="field" id="name" name="name" value="{{ old('name',$user->name ?? '') }}" required maxlength="255"></div>
        <div class="field-wrap"><label for="email">E-mail</label><input class="field" id="email" name="email" type="email" value="{{ old('email',$user->email ?? '') }}" required maxlength="255"></div>
        <div class="field-wrap full"><label for="role">Perfil de acesso</label><select class="field" id="role" name="role" required>
@foreach($roles as $role)<option value="{{ $role->name }}" @selected(old('role',isset($user) ? $user->roles->first()?->name : 'Membro')===$role->name)>{{ $role->name }}</option>
@endforeach</select></div>
        <div class="field-wrap"><label for="password">{{ isset($user) ? 'Nova senha (opcional)' : 'Senha inicial' }}</label><input class="field" id="password" name="password" type="password" autocomplete="new-password" @required(!isset($user)) minlength="8"></div>
        <div class="field-wrap"><label for="password_confirmation">Confirmar senha</label><input class="field" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @required(!isset($user))></div>
        <div class="full"><p class="help">Membros consultam o diretório, participam da oração e contribuem em Comunhão. Líderes também gerenciam os conteúdos. Administradores gerenciam os acessos.</p></div>
        <div class="actions full"><button class="btn btn-primary">Salvar usuário</button><a class="btn" href="{{ route('users.index') }}">Cancelar</a></div>
    </form>
</x-app-layout>
