@auth
@php
    $featuredEbd = \App\Models\Arquivo::query()
        ->where('category', 'ebd')
        ->where('disk', 'local')
        ->whereNotNull('path')
        ->where(function ($query) {
            foreach (['pdf', 'docx', 'pptx', 'doc', 'ppt', 'odt', 'odp', 'txt'] as $extension) {
                $query->orWhere('path', 'like', '%.' . $extension);
            }
        })
        ->latest()->orderByDesc('id')->first();
@endphp
@if($featuredEbd)
    <section aria-label="EBD em destaque" class="member-card" style="margin-bottom:24px;border-left:4px solid #43583c">
        <div style="display:flex;align-items:center;flex-wrap:wrap;gap:12px">
            <div class="module-icon" aria-hidden="true"><x-icon name="book"/></div>
            <p class="eyebrow" style="margin:0">EBD em destaque</p>
            <span class="badge">{{ strtoupper(pathinfo($featuredEbd->path, PATHINFO_EXTENSION)) }}</span>
        </div>
        <h2 style="margin:16px 0 10px;font-size:clamp(1.3rem,3vw,1.75rem);line-height:1.3"><a href="{{ route('files.show', $featuredEbd) }}">{{ $featuredEbd->name }}</a></h2>
        @if($featuredEbd->series)<p class="muted" style="margin:0 0 10px">{{ $featuredEbd->series }}</p>@endif
        <p class="help">Adicionado em {{ $featuredEbd->created_at->timezone('America/Sao_Paulo')->format('d/m/Y') }}</p>
        <div style="display:flex;align-items:center;flex-wrap:wrap;gap:16px;margin-top:18px">
            <a class="btn btn-primary" href="{{ route('files.show', $featuredEbd) }}">Ver material</a>
            <a class="text-link" href="{{ route('files.index', ['category' => 'ebd']) }}">Todos os materiais da EBD</a>
        </div>
    </section>
@endif
@endauth
