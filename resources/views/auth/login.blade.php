<x-guest-layout>
    <div class="login-card">
        <div class="module-icon login-icon"><x-icon name="lock"/></div>
        <p class="eyebrow">Bem-vindo à IBRSP</p>
        <h1>Área de membros</h1>
        <p class="muted" style="margin-top:14px">Entre para acompanhar a vida da nossa igreja.</p>
        @if(config('ibrsp.demo'))<div class="demo-banner" style="border:0;border-radius:7px;margin-top:20px">Demonstração com dados fictícios</div>
@elseif(config('ibrsp.review'))<div class="demo-banner" style="border:0;border-radius:7px;margin-top:20px">Área de membros em preparação</div>
@endif
        <x-auth-session-status class="mb-4" :status="session('status')" />
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field-wrap"><label for="email">E-mail</label><input class="field" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" inputmode="email" autocapitalize="none" spellcheck="false"><x-input-error :messages="$errors->get('email')" class="mt-2"/></div>
            <div class="field-wrap"><label for="password">Senha</label><input class="field" id="password" type="password" name="password" required autocomplete="current-password"><x-input-error :messages="$errors->get('password')" class="mt-2"/></div>
            <label class="check-label" for="remember"><input id="remember" type="checkbox" name="remember">Manter minha sessão neste dispositivo</label>
            <button class="btn btn-primary" type="submit">Entrar</button>
            <p style="margin-top:18px;text-align:center"><a class="text-link" href="{{ route('password.request') }}">Esqueci minha senha</a></p>
        </form>
        <p class="login-foot">O acesso é concedido pela administração da igreja. Se ainda não recebeu suas credenciais, fale com a equipe responsável.</p>
        <p style="margin-top:20px"><a class="text-link" href="https://reformadasp.org/">Site da igreja</a></p>
    </div>
</x-guest-layout>
