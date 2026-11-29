<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">{{ \App\Models\Announcement::KINDS[$announcement->kind] ?? 'Mural' }}</p><h1>{{ $announcement->title }}</h1></div><a class="btn" href="{{ route('wall.index') }}">Voltar ao mural</a></div>
    <article class="panel wall-detail">
        @if(!$announcement->published_at)<p class="badge">Rascunho</p>@endif
        @if($announcement->starts_at)<p class="wall-event-time"><x-icon name="calendar"/>{{ $announcement->starts_at->copy()->setTimezone(config('community.timezone'))->translatedFormat('d \d\e F \d\e Y · H:i') }} · São Paulo</p>
            @if($announcement->location)<p class="muted">{{ $announcement->location }}</p>@endif
        @endif
        @if(\App\Support\YouTubeLink::id($announcement->external_url))
            <x-video-preview :url="$announcement->external_url" :title="$announcement->title" :image="$announcement->cover_image_path ? route('wall.image',$announcement) : null"/>
        @elseif($announcement->cover_image_path)
            <x-file-preview :path="$announcement->cover_image_path" :url="route('wall.image',$announcement)" :title="$announcement->title"/>
        @endif
        <p class="wall-full-text">{{ $announcement->body }}</p>
        @if($announcement->external_url)<p><a class="btn" href="{{ $announcement->external_url }}" target="_blank" rel="noopener noreferrer">Abrir conteúdo ↗</a></p>@endif
        @if(auth()->user()->canManageContent())<div class="card-actions"><a class="btn" data-portal-form href="{{ route('wall.edit',$announcement) }}">Editar</a><form method="POST" action="{{ route('wall.destroy',$announcement) }}">@csrf @method('DELETE')<button class="btn btn-danger">Arquivar</button></form></div>@endif
    </article>
</x-app-layout>
