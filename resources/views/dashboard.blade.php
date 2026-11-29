<x-app-layout>
    <section class="hero">
        <h1>@if(config('ibrsp.review') && in_array(auth()->user()->email, config('ibrsp.directory_hidden_emails', []), true))Graça e paz!@else Graça e paz, {{ explode(' ', auth()->user()->name)[0] }}.@endif</h1>
        <p>Acompanhe a vida da igreja, participe e cuide dos irmãos em oração.</p>
    </section>
    <div class="module-grid" aria-label="Áreas da comunidade">
        <a class="module-card" href="{{ route('wall.index') }}"><span class="module-icon"><x-icon name="wall"/></span><h2>Mural</h2><p>Avisos, cultos e novidades.</p></a>
        <a class="module-card" href="{{ route('calendar.index') }}"><span class="module-icon"><x-icon name="calendar"/></span><h2>Calendário</h2><p>Encontros da igreja.</p></a>
        <a class="module-card" href="{{ route('prayers.index') }}"><span class="module-icon"><x-icon name="heart"/></span><h2>Orações</h2><p>Pedidos e ações de graças.</p></a>
        <a class="module-card" href="{{ route('forms.index') }}"><span class="module-icon"><x-icon name="file"/></span><h2>Participação em atividades</h2><p>Inscrições e confirmações.</p></a>
        <a class="module-card" href="{{ route('files.index', ['category'=>'ebd']) }}"><span class="module-icon"><x-icon name="book"/></span><h2>Escola Bíblica Dominical</h2><p>Aulas e materiais de estudo.</p></a>
        <a class="module-card" href="{{ route('membros.index') }}"><span class="module-icon"><x-icon name="users"/></span><h2>Diretório de membros</h2><p>{{ $memberCount }} {{ $memberCount === 1 ? 'pessoa no diretório' : 'pessoas no diretório' }}.</p></a>
    </div>
    <div class="dashboard-grid">
        <section><div class="section-heading"><h2>Na vida da igreja</h2><a href="{{ route('wall.index') }}">Ver mural</a></div><div class="stack">
            @forelse($announcements as $announcement)
                <article class="notice"><div class="notice-meta">
@if($announcement->pinned)<span class="badge badge-gold">Em destaque</span>
@endif<span>{{ $announcement->published_at?->format('d/m/Y') ?? 'Rascunho' }}</span></div><h3 style="margin:12px 0">{{ $announcement->title }}</h3><p class="muted">{{ Str::limit($announcement->body, 210) }}</p><p style="margin-top:14px"><a class="text-link" href="{{ route('wall.show',$announcement) }}">Ler publicação</a></p></article>
            @empty<div class="empty">Os próximos comunicados da igreja aparecerão aqui.</div>
@endforelse
        </div></section>
        <section><div class="section-heading"><h2>Para crescer na fé</h2><a href="{{ route('files.index') }}">Toda a biblioteca</a></div><div class="panel">
            @forelse($materials as $material)<article class="material-row"><span class="module-icon"><x-icon name="file"/></span><div><a href="{{ route('files.show',$material) }}">{{ $material->name }}</a><p>{{ \App\Models\Arquivo::CATEGORIES[$material->category] ?? 'Material' }}</p></div></article>
@empty<p class="muted">As aulas, os documentos e as pregações estarão disponíveis nesta biblioteca.</p>
@endforelse
        </div><div class="panel" style="margin-top:20px;background:var(--sage-light)"><p class="eyebrow">Cuidamos uns dos outros</p><h3>Há um motivo no seu coração?</h3><p class="muted" style="margin:10px 0 18px">Seu pedido pode ser compartilhado com os membros ou somente com a liderança.</p><a class="btn" data-portal-form href="{{ route('prayers.create') }}">Compartilhar um pedido</a></div></section>
    </div>
</x-app-layout>
