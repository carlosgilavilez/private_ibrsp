<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Diretório</p><h1>Membros arquivados</h1><p class="muted">Registros que não aparecem no diretório ativo.</p></div><a class="btn" href="{{ route('membros.index') }}">Voltar ao diretório</a></div>
    <div class="stack">
        @forelse($membros as $membro)
            <article class="notice"><h2>{{ $membro->name }}</h2><p class="muted">{{ $membro->motivo_exclusao }}</p><p class="help">Arquivado em {{ $membro->deleted_at->format('d/m/Y') }}</p><form class="card-actions" method="POST" action="{{ route('membros.restore',$membro->id) }}">
@csrf<button class="btn btn-primary">Restaurar membro</button></form></article>
        @empty
            <div class="empty"><h2>Nenhum membro arquivado</h2><p>Os registros arquivados aparecerão aqui.</p></div>
        @endforelse
    </div>
</x-app-layout>
