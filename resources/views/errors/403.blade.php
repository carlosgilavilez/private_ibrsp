<x-guest-layout>
    <div class="login-card">
        <div class="module-icon"><x-icon name="lock"/></div>
        <p class="eyebrow">Área de membros</p>
        <h1>Acesso restrito</h1>
        <p class="muted" style="margin-top:18px">Seu perfil não tem permissão para acessar esta página. Se precisar de ajuda, fale com a administração da igreja.</p>
        <p style="margin-top:28px"><a class="btn btn-primary" href="{{ auth()->check() ? route('dashboard') : route('login') }}">{{ auth()->check() ? 'Voltar ao início' : 'Ir para o acesso' }}</a></p>
    </div>
</x-guest-layout>
