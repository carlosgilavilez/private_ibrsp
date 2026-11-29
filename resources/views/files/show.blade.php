<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">{{ \App\Models\Arquivo::CATEGORIES[$file->category] ?? 'Biblioteca' }}</p><h1>{{ $file->name }}</h1><p class="muted">{{ $file->series }}
@if($file->lesson_date) · {{ $file->lesson_date->format('d/m/Y') }}
@endif @if($file->speaker) · {{ $file->speaker }}
@endif</p></div><a class="btn" href="{{ route('files.index',['category'=>$file->category]) }}">Voltar à biblioteca</a></div>
    <div class="panel"><p class="prayer-body">{{ $file->description }}</p><div class="actions">
        @if($file->external_url)<a class="btn btn-primary" href="{{ $file->external_url }}" target="_blank" rel="noopener noreferrer">Abrir material</a><span class="help">O material será aberto no serviço de origem.</span>
        @elseif($file->canBeDownloadedBy(auth()->user()))<a class="btn btn-primary" href="{{ route('files.download',$file) }}">Baixar arquivo</a>
@else<p class="help">O download deste material está restrito pela administração.</p>
@endif
        @if($file->canBeEditedBy(auth()->user()))<form method="POST" action="{{ route('files.destroy',$file) }}">
@csrf @method('DELETE')<button class="btn btn-danger">Arquivar material</button></form>
@endif
    </div></div>
    @if($file->external_url)<x-video-preview :url="$file->external_url" :title="$file->name"/>@endif
    @if($file->path && $file->disk==='local')<x-file-preview :path="$file->path" :url="route('files.preview',$file)" :title="$file->name"/>@endif
</x-app-layout>
