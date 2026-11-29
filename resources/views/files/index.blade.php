<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Conhecimento e comunhão</p><h1>Biblioteca da igreja</h1><p class="muted">Aulas, documentos, pregações e materiais para caminhar juntos.</p></div><a class="btn btn-primary" href="{{ route('files.create') }}"><x-icon name="plus"/>{{ auth()->user()->canManageContent() ? 'Adicionar material' : 'Compartilhar na comunhão' }}</a></div>
    <form class="filters" method="GET"><div class="field-wrap"><label for="search">Buscar material</label><input class="field" id="search" name="search" value="{{ $search }}" placeholder="Título, série ou assunto"></div><div class="field-wrap"><label for="category">Área</label><select class="field" name="category" id="category"><option value="">Todas as áreas</option>
@foreach(\App\Models\Arquivo::CATEGORIES as $key=>$label)<option value="{{ $key }}" @selected($category===$key)>{{ $label }}</option>
@endforeach</select></div><button class="btn btn-primary">Filtrar</button></form>
    @if($category==='ebd' && config('ibrsp.ebd_drive_url'))<div class="flash">As apresentações também estão na pasta da EBD. <a class="text-link" href="{{ config('ibrsp.ebd_drive_url') }}" target="_blank" rel="noopener noreferrer">Consultar no Drive</a></div>
@endif
    <div class="member-grid">
        @forelse($files as $file)<article class="member-card"><div class="module-icon"><x-icon :name="$file->category==='ebd' ? 'book' : 'file'"/></div><span class="badge">{{ \App\Models\Arquivo::CATEGORIES[$file->category] ?? 'Material' }}</span><h3 style="margin:15px 0 10px"><a href="{{ route('files.show',$file) }}">{{ $file->name }}</a></h3>
@if($file->series)<p class="help">{{ $file->series }}</p>
@endif
@if($file->lesson_date)<p class="help">Aula de {{ $file->lesson_date->format('d/m/Y') }}</p>
@endif
@if($file->external_url)<x-video-preview :url="$file->external_url" :title="$file->name"/>
@elseif(\App\Support\FilePreview::kind($file->path)==='image')<a class="wall-cover" href="{{ route('files.show',$file) }}"><img src="{{ route('files.preview',$file) }}" alt="{{ $file->name }}" loading="lazy" decoding="async"></a>@endif
<p class="muted" style="margin-top:14px">{{ Str::limit($file->description,140) }}</p><div class="card-actions"><a class="btn" href="{{ route('files.show',$file) }}">Ver detalhes</a>@if($file->external_url)<a class="text-link" href="{{ $file->external_url }}" target="_blank" rel="noopener noreferrer">Abrir link ↗</a>@endif</div></article>
        @empty<div class="empty full"><h2>A biblioteca está pronta para receber materiais</h2><p>Os arquivos e os links adicionados aparecerão aqui.</p></div>
@endforelse
    </div><div class="pagination">{{ $files->links() }}</div>
</x-app-layout>
