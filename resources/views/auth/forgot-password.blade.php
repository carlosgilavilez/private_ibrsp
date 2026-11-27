<x-guest-layout>
    <div class="login-card"><p class="eyebrow">Área de membros</p><h1>Recuperar acesso</h1><p class="muted" style="margin-top:16px">Informe seu e-mail para solicitar um link de recuperação de senha.</p>
        @if(config('ibrsp.demo') || in_array(config('mail.default'), ['log', 'array'], true))
            <div class="demo-banner" style="margin-top:20px;border-radius:7px">A recuperação por e-mail ainda não está ativa. Para recuperar seu acesso, fale com a administração da igreja.</div>
        @else
            <x-auth-session-status class="mb-4" :status="session('status')"/>
            <form method="POST" action="{{ route('password.email') }}">
@csrf<div class="field-wrap"><label for="email">E-mail</label><input class="field" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"><x-input-error :messages="$errors->get('email')" class="mt-2"/></div><button class="btn btn-primary">Solicitar link</button></form>
        @endif
        <p class="login-foot"><a class="text-link" href="{{ route('login') }}">Voltar ao acesso</a></p>
    </div>
</x-guest-layout>
