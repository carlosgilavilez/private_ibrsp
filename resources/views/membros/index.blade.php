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
                    <article class="bg-gradient-to-b from-slate-800 to-slate-900 border border-slate-700/50 rounded-xl p-6 flex flex-col items-center text-center hover:border-slate-500 hover:shadow-xl hover:-translate-y-1 transition-all duration-200">
                        <div class="w-32 h-32 rounded-full overflow-hidden border-2 border-slate-600/50 shadow-md bg-slate-700 flex items-center justify-center">
                            @if ($membro->foto)
                                <img src="{{ asset('storage/' . $membro->foto) }}" alt="Foto de {{ $membro->name }}" class="w-full h-full object-cover object-top" loading="lazy">
                            @else
                                <svg class="w-14 h-14 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.5-1.632z" /></svg>
                            @endif
                        </div>
                        <div class="mt-4 flex-grow">
                            <h2 class="text-lg font-semibold text-white tracking-wide mb-1">{{ $membro->name }}</h2>
                            <div class="space-y-1">
                                <p class="text-xs text-slate-300 flex items-center justify-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" /><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" /></svg>
                                    <span class="break-all">{{ $membro->email }}</span>
                                </p>
                                @if ($membro->telefone)
                                <p class="text-xs text-slate-300 flex items-center justify-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.518.76a11.034 11.034 0 006.364 6.364l.76-1.518a1 1 0 011.06-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" /></svg>
                                    {{ $membro->telefone }}
                                </p>
                                @endif
                            </div>
                            @if ($membro->aniversario)
                                <span class="inline-block text-xs bg-slate-700/60 text-slate-300 px-3 py-1 rounded-full mt-3">{{ $membro->aniversario_formatado }}</span>
                            @endif
                        </div>
                        @hasanyrole('Admin|Líder')
                            <a href="{{ route('membros.edit', $membro) }}" class="mt-3 text-xs text-blue-400 hover:text-blue-300 flex items-center gap-1 font-medium">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                                Editar Dados
                            </a>
                        @endhasanyrole
                    </article>
                @endforeach
            </div>
            <div class="mt-10">{{ $membros->links() }}</div>
        @endif
    </div>
</x-app-layout>
