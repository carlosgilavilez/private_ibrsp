<x-app-layout>
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('prayers.index') }}">Orações</a><span aria-hidden="true">/</span><span>Pedidos recebidos</span></nav>
    <div class="page-heading">
        <div><h1>Pedidos recebidos</h1><p class="muted">Acompanhe os pedidos enviados pelos membros.</p></div>
        <a class="btn" href="{{ route('prayers.index') }}">Voltar a Orações</a>
    </div>
    <form class="prayer-inbox-filters" method="GET" action="{{ route('prayers.received') }}">
        <div class="field-wrap"><label for="search">Buscar pedido</label><input class="field" id="search" name="search" value="{{ $filters['search'] }}" maxlength="150" placeholder="Título, pessoa ou membro" type="search"></div>
        <div class="field-wrap"><label for="status">Situação</label><select class="field" id="status" name="status">@foreach(['todos'=>'Todos os pedidos','em_oracao'=>'Em oração','respondido'=>'Ações de graças'] as $value=>$label)<option value="{{ $value }}" @selected($filters['status']===$value)>{{ $label }}</option>@endforeach</select></div>
        <div class="field-wrap"><label for="audience">Compartilhamento</label><select class="field" id="audience" name="audience">@foreach(['todos'=>'Todos','lideranca'=>'Somente a liderança e autor','membros'=>'Com os membros'] as $value=>$label)<option value="{{ $value }}" @selected($filters['audience']===$value)>{{ $label }}</option>@endforeach</select></div>
        <div class="actions"><button class="btn btn-primary">Filtrar</button><a class="text-link" href="{{ route('prayers.received') }}">Limpar</a></div>
    </form>
    <div class="prayer-inbox-toolbar">
        <p class="help">{{ $prayers->total() }} {{ $prayers->total()===1 ? 'pedido encontrado' : 'pedidos encontrados' }}</p>
        <div class="actions"><a class="btn" href="{{ route('prayers.received.print', $filters) }}" target="_blank" rel="noopener">Imprimir pedidos</a><a class="btn" href="{{ route('prayers.received.pdf', $filters) }}">Baixar PDF</a></div>
    </div>
    <p class="help prayer-inbox-privacy">Pedidos reservados continuam visíveis somente à liderança e ao autor. A impressão e o PDF seguem os filtros acima.</p>
    <div class="prayer-inbox-list">
        @forelse($prayers as $prayer)
            <article class="notice prayer-inbox-item">
                <div class="notice-meta"><span class="badge {{ $prayer->audience==='lideranca' ? 'badge-private' : '' }}">{{ $prayer->audience==='lideranca' ? 'Somente a liderança e o autor' : 'Com os membros' }}</span><span class="badge {{ $prayer->status==='respondido' ? 'badge-gold' : '' }}">{{ $prayer->status==='respondido' ? 'Ação de graças' : 'Em oração' }}</span></div>
                <h2>{{ $prayer->subject }}</h2>
                <p class="help">Enviado por {{ $prayer->user?->name ?? 'Conta arquivada' }} · <time datetime="{{ $prayer->created_at->toIso8601String() }}">{{ $prayer->created_at->timezone('America/Sao_Paulo')->format('d/m/Y \à\s H:i') }}</time></p>
                <p class="prayer-inbox-person">Por quem orar: {{ $prayer->person }}</p>
                <details class="prayer-inbox-detail"><summary>Ver pedido completo</summary><p class="prayer-body">{{ $prayer->body }}</p><div class="actions">@foreach($prayer->categories ?? [] as $category)<span class="badge">{{ $category }}</span>@endforeach</div></details>
                <div class="card-actions"><form method="POST" action="{{ route('prayers.status', $prayer) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $prayer->status==='em_oracao' ? 'respondido' : 'em_oracao' }}"><button class="btn">{{ $prayer->status==='em_oracao' ? 'Registrar ação de graças' : 'Continuar em oração' }}</button></form></div>
            </article>
        @empty
            <div class="empty"><h2>{{ $filters['search']!=='' || $filters['status']!=='todos' || $filters['audience']!=='todos' ? 'Nenhum pedido neste filtro' : 'Nenhum pedido recebido' }}</h2><p>Os pedidos enviados pelos membros aparecerão aqui.</p></div>
        @endforelse
    </div>
    <div class="pagination">{{ $prayers->links() }}</div>
</x-app-layout>
