<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Comunhão</p><h1>Diretório de membros</h1><p class="muted">Conheça e encontre os irmãos da nossa comunidade.</p></div>
@if(auth()->user()->canManageContent())<div class="actions"><a class="btn btn-primary" href="{{ route('membros.create') }}">Adicionar membro</a><a class="btn" href="{{ route('membros.excluidos') }}">Membros arquivados</a></div>
@endif</div>
    <form class="filters" method="GET"><div class="field-wrap"><label for="search">Buscar por nome</label><input id="search" class="field" name="search" value="{{ $search }}" placeholder="Nome do membro"></div><button class="btn btn-primary">Buscar</button>
@if($search)<a class="btn" href="{{ route('membros.index') }}">Limpar busca</a>
@endif</form>
    <p class="help" style="margin-bottom:20px">{{ $membros->total() }} {{ $membros->total()===1 ? 'pessoa encontrada' : 'pessoas encontradas' }} · Informações exclusivas para a comunidade da igreja.</p>
    <div class="member-grid">
        @forelse($membros as $membro)
        <article class="member-card" id="membro-{{ $membro->id }}">
            <div class="member-head">
@if($membro->foto && Storage::disk('local')->exists('membros/'.basename($membro->foto)))<span class="member-portrait" style="{{ $portraitStyles[basename($membro->foto)] ?? '' }}"><img class="member-photo {{ isset($portraitStyles[basename($membro->foto)]) ? 'member-photo-framed' : '' }}" src="{{ route('membros.photo',$membro) }}" alt="Foto de {{ $membro->name }}" width="144" height="144" loading="lazy" decoding="async"></span>
@else<span class="avatar member-portrait member-initial" aria-hidden="true">{{ mb_substr($membro->name,0,1) }}</span>
@endif<h3>{{ $membro->name }}</h3></div>
            <dl>@if($membro->email)<div><dt>E-mail</dt><dd><a href="mailto:{{ $membro->email }}">{{ $membro->email }}</a></dd></div>@endif
@foreach(['telefone'=>'Telefone','aniversario'=>'Aniversário','endereco'=>'Endereço','profissao'=>'Profissão','filhos'=>'Família / filhos'] as $field=>$label)
@if($membro->$field)<div><dt>{{ $label }}</dt><dd>{{ $membro->$field }}</dd></div>
@endif
@endforeach</dl>
            @if(auth()->user()->canManageContent())<div class="card-actions"><a class="btn" data-portal-form href="{{ route('membros.edit',['membro'=>$membro,'return_to'=>request()->getRequestUri().'#membro-'.$membro->id]) }}">Editar dados</a>
@if(!$membro->isAdministrator())<details style="width:100%"><summary class="help" style="cursor:pointer">Arquivar membro</summary><form action="{{ route('membros.exclude',$membro) }}" method="POST" style="margin-top:12px">
@csrf<label class="form-label" for="motivo-{{ $membro->id }}">Motivo do arquivamento</label><input class="field" id="motivo-{{ $membro->id }}" name="motivo_exclusao" required maxlength="255"><button class="btn btn-danger" style="margin-top:10px">Arquivar</button></form></details>
@endif</div>
@endif
        </article>
        @empty<div class="empty full"><h2>Nenhum membro encontrado</h2><p>Tente buscar outro nome ou consulte a administração.</p></div>
@endforelse
    </div>
    <div class="pagination">{{ $membros->links() }}</div>
</x-app-layout>
