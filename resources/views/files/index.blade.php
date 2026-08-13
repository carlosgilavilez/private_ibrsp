<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 md:px-8 py-8 md:py-12">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between mb-8">
            <div>
                <span class="inline-block bg-ibrsp-badge text-ibrsp-slate font-semibold text-xs px-3 py-1 rounded-full mb-3">Área exclusiva para membros</span>
                <h1 class="font-serif text-4xl font-bold text-ibrsp-dark">Materiais oficiais</h1>
                <p class="mt-2 text-gray-500">Arquivos, estudos e comunicados da IBRSP.</p>
            </div>
            @role('Administrador|Líder')
                <a href="{{ route('files.create') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-full bg-ibrsp-slate text-white font-semibold hover:bg-ibrsp-dark transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Novo upload
                </a>
            @endrole
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
            @forelse ($files as $file)
                <article class="p-5 sm:p-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="shrink-0 w-11 h-11 rounded-2xl bg-ibrsp-badge text-ibrsp-slate flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" /><path stroke-linecap="round" stroke-linejoin="round" d="M14 2v6h6M8 13h8M8 17h5" /></svg>
                        </div>
                        <div class="min-w-0">
                            <h2 class="font-semibold text-ibrsp-dark truncate">{{ $file->name }}</h2>
                            @if ($file->description)<p class="mt-1 text-sm text-gray-500">{{ $file->description }}</p>@endif
                            <p class="mt-2 text-xs text-gray-400">
                                {{ number_format($file->size / 1024, 1, ',', '.') }} KB &bull; {{ $file->created_at->format('d/m/Y') }}
                                @if ($file->user) &bull; Enviado por {{ $file->user->name }} @endif
                            </p>
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $file->path) }}" download class="inline-flex items-center justify-center shrink-0 px-4 py-2 rounded-full border border-ibrsp-slate text-sm font-semibold text-ibrsp-slate hover:bg-ibrsp-slate hover:text-white transition-colors">Baixar</a>
                </article>
            @empty
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto w-14 h-14 rounded-full bg-ibrsp-badge text-ibrsp-slate flex items-center justify-center"><svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" /></svg></div>
                    <h2 class="mt-4 font-serif text-2xl font-bold text-ibrsp-dark">Nenhum material disponível</h2>
                    <p class="mt-2 text-gray-500">Os novos materiais aparecerão aqui.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
