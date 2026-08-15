<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 py-8 md:py-12">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="inline-block rounded-full bg-ibrsp-badge px-3 py-1 text-xs font-semibold text-ibrsp-slate">Administração IBRSP</span>
                <h1 class="mt-3 font-serif text-4xl font-bold text-ibrsp-dark">Gestão de Usuários</h1>
                <p class="mt-2 text-gray-500">Gerencie as contas e permissões de acesso à plataforma.</p>
            </div>
            <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-ibrsp-dark to-ibrsp-slate px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 transition hover:-translate-y-0.5 hover:shadow-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Adicionar Novo Usuário
            </a>
        </div>

        @if (session('status'))
            <div class="mt-8 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <div class="mt-8 overflow-hidden rounded-2xl border border-slate-700/60 bg-gradient-to-br from-slate-800 to-slate-950 shadow-xl">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-700/70 text-left">
                    <thead class="bg-slate-950/40">
                        <tr>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-300">Nome</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-300">E-mail</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-300">Papel</th>
                            <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-300 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-700/60">
                        @forelse ($users as $user)
                            <tr class="transition-colors hover:bg-white/5">
                                <td class="whitespace-nowrap px-6 py-4 font-semibold text-white">{{ $user->name }}</td>
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-300">{{ $user->email }}</td>
                                <td class="px-6 py-4"><div class="flex flex-wrap gap-2">@forelse ($user->roles as $role)<span class="rounded-full bg-sky-400/15 px-3 py-1 text-xs font-semibold text-sky-200 ring-1 ring-inset ring-sky-300/20">{{ $role->name }}</span>@empty<span class="text-sm text-slate-400">Sem papel</span>@endforelse</div></td>
                                <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('users.edit', $user) }}" class="text-blue-400 hover:text-blue-300">Editar</a>
                                        @if ($user->email !== 'a.carlosgil.a@gmail.com')
                                            <form method="POST" action="{{ route('users.destroy', $user) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-400 hover:text-red-300">Excluir</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-14 text-center text-slate-300">Nenhum usuário cadastrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($users->hasPages())<div class="mt-8">{{ $users->links() }}</div>@endif
    </div>
</x-app-layout>
