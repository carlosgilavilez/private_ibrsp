<x-mail::message>
# Bem-vindo(a) à área restrita da IBRSP!

Olá, {{ $user->name }}.

Que a graça e a paz do Senhor estejam com você.

Você foi convidado(a) para acessar o portal de membros da nossa igreja. Clique no botão abaixo para definir sua senha segura e ter acesso.

<x-mail::button :url="route('password.reset', ['token' => $token, 'email' => $user->email])">
Definir Senha
</x-mail::button>

Este link de convite expirará em 24 horas.

Se você não esperava este convite, pode ignorar este e-mail com segurança.

Atenciosamente,<br>
{{ config('app.name') }}
</x-mail::message>
