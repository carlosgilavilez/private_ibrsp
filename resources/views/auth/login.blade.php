<x-guest-layout>
    <div class="login-card">
        <h1>Área de membros</h1>
        @if(config('ibrsp.demo'))<p class="login-review">Demonstração · Dados fictícios</p>
@elseif(config('ibrsp.review'))<p class="login-review">Acesso de revisão</p>
@endif
        <x-auth-session-status class="mb-4" :status="session('status')" />
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field-wrap"><label for="email">E-mail</label><input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" inputmode="email" autocapitalize="none" spellcheck="false"><x-input-error :messages="$errors->get('email')" class="mt-2"/></div>
            <div class="field-wrap"><label for="password">Senha</label><input class="field" id="password" type="password" name="password" required autocomplete="current-password"><x-input-error :messages="$errors->get('password')" class="mt-2"/></div>
            <div class="login-options"><label class="check-label" for="remember"><input id="remember" type="checkbox" name="remember">Manter conectado</label><a class="text-link" href="{{ route('password.request') }}">Esqueci minha senha</a></div>
            <button class="btn btn-primary" type="submit">Entrar</button>
        </form>
        <p class="login-site-link"><a class="text-link" href="https://reformadasp.org/">Site da igreja</a></p>
    </div>
</x-guest-layout>
