<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Na vida da igreja</p><h1>Mural</h1><p class="muted">Avisos, encontros e conteúdos para caminhar juntos.</p></div><div class="actions"><a class="btn" href="{{ route('calendar.index') }}"><x-icon name="calendar"/>Calendário</a>@if(auth()->user()->canManageContent())<a class="btn btn-primary" data-portal-form href="{{ route('wall.create') }}"><x-icon name="plus"/>Publicar</a>@endif</div></div>
    <nav class="wall-tabs" aria-label="Tipos de conteúdo"><a href="{{ route('wall.index', array_filter(['search'=>$search])) }}" @if(!$type) aria-current="page" @endif>Tudo</a>@foreach(\App\Support\CommunityWall::TYPES as $key=>$label)<a href="{{ route('wall.index', array_filter(['type'=>$key,'search'=>$search])) }}" @if($type===$key) aria-current="page" @endif>{{ $label }}</a>@endforeach</nav>
    <form class="filters wall-search" method="GET">@if($type)<input type="hidden" name="type" value="{{ $type }}">@endif<div class="field-wrap"><label for="wall-search" class="sr-only">Buscar no mural</label><input class="field" id="wall-search" name="search" value="{{ $search }}" maxlength="200" placeholder="Buscar no mural"></div><button class="btn" type="submit">Buscar</button>@if($search)<a class="btn" href="{{ route('wall.index', array_filter(['type'=>$type])) }}">Limpar</a>@endif</form>
    <div class="wall-layout"><section class="wall-feed" aria-label="Publicações">
    @if(!$search && in_array((string) $type, ['', 'biblioteca'], true) && (int) request()->query('page', 1) === 1)
        <x-featured-ebd/>
    @endif
    <div class="stack">
    @forelse($entries as $entry)
        @php
            $url = match($entry->source) { 'file' => route('files.show',$entry->id), 'form' => route('forms.show',$entry->id), default => route('wall.show',$entry->id) };
            $icon = match($entry->kind) { 'culto'=>'play', 'atividade'=>'calendar', 'biblioteca'=>'book', 'link'=>'link', default=>'bell' };
            $date = \Carbon\CarbonImmutable::parse($entry->feed_at)->setTimezone(config('community.timezone'));
            $image = $entry->image_path ? ($entry->source === 'file' ? route('files.preview',$entry->id) : route('wall.image',$entry->id)) : null;
        @endphp
        <article class="wall-card" id="{{ $entry->source }}-{{ $entry->id }}">
            <div class="wall-card-meta"><span class="wall-type-icon"><x-icon :name="$icon"/></span><div><span class="wall-type">{{ \App\Support\CommunityWall::TYPES[$entry->kind] ?? 'Publicação' }}</span><time datetime="{{ $date->toAtomString() }}">@if($entry->source === 'file')Adicionado em @endif{{ $date->format('d/m/Y') }}</time></div>@if($entry->pinned)<span class="badge badge-gold">Em destaque</span>@endif @if(!$entry->published_at)<span class="badge">Rascunho</span>@elseif(\Carbon\CarbonImmutable::parse($entry->published_at)->isFuture())<span class="badge">Agendado</span>@endif</div>
            <h2><a href="{{ $url }}">{{ $entry->title }}</a></h2>
            @if($entry->starts_at)<p class="wall-event-time"><x-icon name="calendar"/>{{ \Carbon\CarbonImmutable::parse($entry->starts_at)->setTimezone(config('community.timezone'))->translatedFormat('d \d\e F · H:i') }}@if($entry->location)<span> · {{ $entry->location }}</span>@endif</p>@endif
            @if($entry->body)<p class="wall-excerpt">{{ Str::limit($entry->body, 360) }}</p>@endif
            @if(\App\Support\YouTubeLink::id($entry->external_url))<x-video-preview :url="$entry->external_url" :title="$entry->title" :image="$image"/>
            @elseif($image)<a class="wall-cover" href="{{ $url }}"><img src="{{ $image }}" alt="{{ $entry->title }}" loading="lazy" decoding="async"></a>@endif
            @if($entry->external_url && !\App\Support\YouTubeLink::id($entry->external_url))<a class="link-preview" href="{{ $entry->external_url }}" target="_blank" rel="noopener noreferrer"><x-icon name="link"/><span><strong>{{ $entry->title }}</strong><small>{{ parse_url($entry->external_url, PHP_URL_HOST) }} ↗</small></span></a>@endif
            <div class="wall-card-actions"><a class="text-link" href="{{ $url }}">{{ match($entry->source) { 'file'=>'Ver na biblioteca', 'form'=>'Ver atividade', default=>'Ler publicação' } }}</a>@if($entry->external_url)<a class="text-link" href="{{ $entry->external_url }}" target="_blank" rel="noopener noreferrer">{{ \App\Support\YouTubeLink::id($entry->external_url) ? 'Abrir no YouTube ↗' : 'Abrir link ↗' }}</a>@endif @if($entry->source==='announcement' && auth()->user()->canManageContent())<a class="wall-edit" data-portal-form href="{{ route('wall.edit',$entry->id) }}">Editar</a>@endif</div>
        </article>
    @empty<div class="empty"><h2>Nenhuma publicação encontrada</h2><p>Tente outro assunto ou tipo de conteúdo.</p></div>@endforelse
    </div><div class="pagination">{{ $entries->links() }}</div></section>
    <aside class="wall-aside"><section class="panel upcoming-panel"><div class="section-heading"><h2>Próximos encontros</h2></div>@forelse($upcoming as $entry)<a class="upcoming-entry" href="{{ $entry['url'] }}" @if($entry['usual']) target="_blank" rel="noopener noreferrer" @endif><span class="date-tile"><strong>{{ $entry['starts_at']->format('d') }}</strong><span>{{ $entry['starts_at']->translatedFormat('M') }}</span></span><span><strong>{{ $entry['title'] }}</strong><small>{{ $entry['starts_at']->translatedFormat('D · H:i') }}@if($entry['usual']) · Horário habitual @endif</small>@if($entry['confirmation'])<small>Confirmar realização</small>@endif</span></a>@empty<p class="muted">Os próximos encontros aparecerão aqui.</p>@endforelse<a class="text-link" href="{{ route('calendar.index') }}">Ver calendário</a></section><p class="wall-privacy"><x-icon name="lock"/>Um espaço para os membros da igreja.</p></aside></div>
</x-app-layout>
