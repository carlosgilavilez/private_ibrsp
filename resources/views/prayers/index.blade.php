<x-app-layout>
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('forms.index') }}">Formulários</a><span aria-hidden="true">/</span><span aria-current="page">Orações</span></nav>
    <div class="page-heading"><div><p class="eyebrow">Cuidando uns dos outros</p><h1>Vamos orar juntos</h1><p class="muted">Compartilhe seus motivos e acompanhe os pedidos da comunidade.</p></div><a class="btn btn-primary" href="{{ route('prayers.create') }}"><x-icon name="plus"/>Compartilhar um pedido</a></div>
    <nav class="tabs" aria-label="Situação dos pedidos">
@foreach(['em_oracao'=>'Em oração','respondido'=>'Ações de graças','todos'=>'Todos os pedidos'] as $key=>$label)<a href="{{ route('prayers.index',['status'=>$key]) }}" @if($status===$key) aria-current="page" @endif>{{ $label }}</a>
@endforeach</nav>
    <p class="help" style="margin-bottom:22px">Pedidos destinados somente à liderança são vistos pelo autor e pela equipe de liderança.</p>
    <div class="prayer-grid">
@forelse($prayers as $prayer)<article class="notice"><div class="notice-meta"><span class="badge {{ $prayer->audience==='lideranca' ? 'badge-private' : '' }}">{{ $prayer->audience==='lideranca' ? 'Somente a liderança' : 'Compartilhado com os membros' }}</span>
@if($prayer->status==='respondido')<span class="badge badge-gold">Ação de graças</span>
@endif</div><h2>{{ $prayer->subject }}</h2><p class="help">Por {{ $prayer->person }}</p><p class="prayer-body">{{ $prayer->body }}</p><div class="actions">
@foreach($prayer->categories as $category)<span class="badge">{{ $category }}</span>
@endforeach</div><p class="help" style="margin-top:18px">{{ $prayer->user?->name ?? 'Membro' }} · {{ $prayer->created_at->format('d/m/Y') }}</p>
        <div class="card-actions"><form action="{{ route('prayers.support',$prayer) }}" method="POST">
@csrf<input type="hidden" name="support" value="{{ $prayer->is_supporting ? '0' : '1' }}"><button class="btn {{ $prayer->is_supporting ? 'btn-primary' : '' }}" aria-pressed="{{ $prayer->is_supporting ? 'true' : 'false' }}"><x-icon name="heart"/>{{ $prayer->is_supporting ? 'Estou orando' : 'Quero orar' }} · {{ $prayer->supporters_count }}</button></form>
        @if($prayer->canBeEditedBy(auth()->user()))<a class="btn" href="{{ route('prayers.edit',$prayer) }}">Editar</a><form method="POST" action="{{ route('prayers.status',$prayer) }}">
@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $prayer->status==='em_oracao' ? 'respondido' : 'em_oracao' }}"><button class="btn">{{ $prayer->status==='em_oracao' ? 'Registrar ação de graças' : 'Continuar em oração' }}</button></form><form method="POST" action="{{ route('prayers.destroy',$prayer) }}">
@csrf @method('DELETE')<button class="btn btn-danger">Arquivar</button></form>
@endif</div>
    </article>
@empty<div class="empty full"><h2>Um espaço para cuidar em oração</h2><p>Compartilhe um pedido ou volte depois para acompanhar os irmãos.</p></div>
@endforelse</div><div class="pagination">{{ $prayers->links() }}</div>
</x-app-layout>
