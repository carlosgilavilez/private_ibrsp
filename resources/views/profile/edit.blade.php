<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Minha conta</p><h1>Meu perfil</h1><p class="muted">Cuide das suas informações e do acesso à comunidade.</p></div></div>
    <div class="stack form-card profile-sections">
        <div class="panel">@include('profile.partials.update-profile-information-form')</div>
        <div class="panel">@include('profile.partials.update-password-form')</div>
        <div class="panel">@include('profile.partials.delete-user-form')</div>
    </div>
</x-app-layout>
