<x-app-layout>
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('forms.index') }}">Participação em atividades</a><span aria-hidden="true">/</span><a href="{{ route('forms.show',$form) }}">{{ $form->title }}</a></nav>
    <div class="page-heading"><div><p class="eyebrow">Acesso da liderança</p><h1>Respostas</h1><p class="muted">{{ $form->title }} · {{ $responses->total() }} {{ $responses->total()===1 ? 'resposta recebida' : 'respostas recebidas' }}</p></div><a class="btn" href="{{ route('forms.export',$form) }}">Exportar CSV</a></div>
    <div class="stack">@forelse($responses as $response)<article class="panel"><div class="section-heading"><h2>{{ $response->user?->name ?? 'Membro' }}</h2><span class="help">{{ $response->created_at->format('d/m/Y H:i') }}</span></div>@include('forms.answers')</article>@empty<div class="empty">As respostas dos membros aparecerão aqui.</div>@endforelse</div>
    <div class="pagination">{{ $responses->links() }}</div>
</x-app-layout>
