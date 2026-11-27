<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Na vida da igreja</p><h1>Comunicados</h1><p class="muted">Avisos, encontros e orientações para a nossa comunidade.</p></div>
@if(auth()->user()->canManageContent())<a class="btn btn-primary" href="{{ route('announcements.create') }}"><x-icon name="plus"/>Novo comunicado</a>
@endif</div>
    <form class="filters" method="GET"><div class="field-wrap"><label for="search">Buscar comunicado</label><input class="field" id="search" name="search" value="{{ $search }}" placeholder="Título ou assunto"></div><button class="btn btn-primary">Buscar</button></form>
    <div class="stack">
@forelse($announcements as $announcement)<article class="notice" id="comunicado-{{ $announcement->id }}"><div class="notice-meta">
@if($announcement->pinned)<span class="badge badge-gold">Em destaque</span>
@endif @if(!$announcement->published_at)<span class="badge">Rascunho</span>
@else<time datetime="{{ $announcement->published_at->toAtomString() }}">{{ $announcement->published_at->format('d/m/Y') }}</time>
@endif <span>{{ $announcement->user?->name ?? 'Administração' }}</span></div><h2>{{ $announcement->title }}</h2><p class="body-text">{{ $announcement->body }}</p>
@if(auth()->user()->canManageContent())<div class="card-actions"><a class="btn" href="{{ route('announcements.edit',$announcement) }}">Editar</a><form method="POST" action="{{ route('announcements.destroy',$announcement) }}">
@csrf @method('DELETE')<button class="btn btn-danger">Arquivar</button></form></div>
@endif</article>
@empty<div class="empty"><h2>Nenhum comunicado por aqui</h2><p>Os próximos avisos da igreja aparecerão neste espaço.</p></div>
@endforelse</div>
    <div class="pagination">{{ $announcements->links() }}</div>
</x-app-layout>
