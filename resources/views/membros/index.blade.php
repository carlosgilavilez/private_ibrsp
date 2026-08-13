<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 py-8 md:py-12">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between mb-8">
            <div>
                <span class="inline-block bg-ibrsp-badge text-ibrsp-slate font-semibold text-xs px-3 py-1 rounded-full mb-3">Comunidade IBRSP</span>
                <h1 class="font-serif text-4xl font-bold text-ibrsp-dark">Diretório de Membros</h1>
                <p class="mt-2 text-gray-500">Encontre e conheça os membros da nossa comunidade.</p>
            </div>
            <form method="GET" action="{{ route('membros.index') }}" class="w-full md:w-80">
                <label for="search" class="sr-only">Buscar membro</label>
                <div class="flex gap-2">
                    <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Buscar por nome ou e-mail" class="min-w-0 flex-1 rounded-xl border-gray-300 text-sm focus:border-ibrsp-slate focus:ring-ibrsp-slate">
                    <button type="submit" class="rounded-xl bg-ibrsp-slate px-4 py-2 text-sm font-semibold text-white hover:bg-ibrsp-dark transition-colors">Buscar</button>
                </div>
            </form>
        </div>

        @if ($membros->isEmpty())
            <div class="rounded-xl bg-white p-12 text-center shadow-sm border border-gray-100">
                <h2 class="font-serif text-2xl font-bold text-ibrsp-dark">Nenhum membro encontrado</h2>
                <p class="mt-2 text-gray-500">Tente buscar por outro nome ou e-mail.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach ($membros as $membro)
                    <article class="bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700/60 rounded-xl p-5 text-white hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                        <div class="mx-auto w-28 h-28 rounded-full overflow-hidden border-4 border-white/10 bg-slate-700 flex items-center justify-center">
                            @if ($membro->foto)
                                <img src="{{ asset('storage/membros/' . $membro->foto) }}" alt="Foto de {{ $membro->name }}" class="w-full h-full object-cover" loading="lazy">
                            @else
                                <svg class="w-14 h-14 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.5-1.632z" /></svg>
                            @endif
                        </div>
                        <div class="mt-5 text-center">
                            <h2 class="font-serif text-xl font-bold leading-tight">{{ $membro->name }}</h2>
                            <p class="mt-2 text-sm text-slate-300 break-words">{{ $membro->email }}</p>
                            @if ($membro->telefone)<p class="mt-2 text-sm text-slate-300">{{ $membro->telefone }}</p>@endif
                            @if ($membro->aniversario)<p class="mt-2 text-sm text-slate-300">Aniversário: {{ $membro->aniversario }}</p>@endif
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-10">{{ $membros->links() }}</div>
        @endif
    </div>
</x-app-layout>
