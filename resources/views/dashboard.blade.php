<x-app-layout>
    <section class="hero">
        <p class="eyebrow">Sua comunidade, mais perto</p>
        <h1>@if(config('ibrsp.review') && in_array(auth()->user()->email, config('ibrsp.directory_hidden_emails', []), true))Graça e paz!@else Graça e paz, {{ explode(' ', auth()->user()->name)[0] }}.@endif</h1>
        <p>Acompanhe os comunicados, encontre os materiais das aulas e compartilhe seus motivos de oração. Que este espaço fortaleça nossa comunhão em Cristo.</p>
        <div class="hero-footer"><span>Escrituras no centro</span><span>Comunhão no dia a dia</span><span>Soli Deo Gloria</span></div>
    </section>
    <div class="module-grid" aria-label="Áreas da comunidade">
        <a class="module-card" href="{{ route('announcements.index') }}"><span class="module-icon"><x-icon name="bell"/></span><h2>Comunicados</h2><p>Os avisos e as novidades da nossa igreja em um só lugar.</p><span class="module-meta">Acompanhar os avisos</span></a>
        <a class="module-card" href="{{ route('forms.index') }}"><span class="module-icon"><x-icon name="file"/></span><h2>Formulários</h2><p>Envie pedidos de oração e participe das atividades da igreja.</p><span class="module-meta">Orações e participação</span></a>
        <a class="module-card" href="{{ route('files.index', ['category'=>'ebd']) }}"><span class="module-icon"><x-icon name="book"/></span><h2>Escola Bíblica Dominical</h2><p>Revisite as aulas e aprofunde o estudo da Palavra.</p><span class="module-meta">Explorar os materiais</span></a>
        <a class="module-card" href="{{ route('membros.index') }}"><span class="module-icon"><x-icon name="users"/></span><h2>Diretório de membros</h2><p>Encontre os irmãos e mantenha nossos laços de comunhão.</p><span class="module-meta">{{ $memberCount }} {{ $memberCount === 1 ? 'pessoa no diretório' : 'pessoas no diretório' }}</span></a>
    </div>
    <div class="dashboard-grid">
        <section><div class="section-heading"><h2>Na vida da igreja</h2><a href="{{ route('announcements.index') }}">Todos os comunicados</a></div><div class="stack">
            @forelse($announcements as $announcement)
                <article class="notice"><div class="notice-meta">
@if($announcement->pinned)<span class="badge badge-gold">Em destaque</span>
@endif<span>{{ $announcement->published_at?->format('d/m/Y') ?? 'Rascunho' }}</span></div><h3 style="margin:12px 0">{{ $announcement->title }}</h3><p class="muted">{{ Str::limit($announcement->body, 210) }}</p><p style="margin-top:14px"><a class="text-link" href="{{ route('announcements.index') }}#comunicado-{{ $announcement->id }}">Ler comunicado</a></p></article>
            @empty<div class="empty">Os próximos comunicados da igreja aparecerão aqui.</div>
@endforelse
        </div></section>
        <section><div class="section-heading"><h2>Para crescer na fé</h2><a href="{{ route('files.index') }}">Toda a biblioteca</a></div><div class="panel">
            @forelse($materials as $material)<article class="material-row"><span class="module-icon"><x-icon name="file"/></span><div><a href="{{ route('files.show',$material) }}">{{ $material->name }}</a><p>{{ \App\Models\Arquivo::CATEGORIES[$material->category] ?? 'Material' }}</p></div></article>
@empty<p class="muted">As aulas, os documentos e as pregações estarão disponíveis nesta biblioteca.</p>
@endforelse
        </div><div class="panel" style="margin-top:20px;background:var(--sage-light)"><p class="eyebrow">Cuidamos uns dos outros</p><h3>Há um motivo no seu coração?</h3><p class="muted" style="margin:10px 0 18px">Seu pedido pode ser compartilhado com os membros ou somente com a liderança.</p><a class="btn" href="{{ route('prayers.create') }}">Compartilhar um pedido</a></div></section>
    </div>
</x-app-layout>
