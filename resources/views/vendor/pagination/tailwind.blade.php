@if($paginator->hasPages())
<nav class="stack" aria-label="Navegação em resultados paginados">
    <p class="help">Exibindo {{ $paginator->firstItem() }} até {{ $paginator->lastItem() }} de {{ $paginator->total() }} resultados</p>
    <div class="actions">
        @if($paginator->onFirstPage())<span class="btn" aria-disabled="true">Anterior</span>@else<a class="btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">Anterior</a>@endif
        @foreach($elements as $element)
            @if(is_string($element))<span class="help">{{ $element }}</span>@endif
            @if(is_array($element))
                @foreach($element as $page=>$url)
                    @if($page==$paginator->currentPage())<span class="btn btn-primary" aria-current="page">{{ $page }}</span>@else<a class="btn" href="{{ $url }}" aria-label="Ir para a página {{ $page }}">{{ $page }}</a>@endif
                @endforeach
            @endif
        @endforeach
        @if($paginator->hasMorePages())<a class="btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Próximo</a>@else<span class="btn" aria-disabled="true">Próximo</span>@endif
    </div>
</nav>
@endif
