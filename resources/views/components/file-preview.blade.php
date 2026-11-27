@props(['path','url','title'])
@php($kind=\App\Support\FilePreview::kind($path))
<section class="preview-section" aria-label="Pré-visualização de {{ $title }}">
    <div class="section-heading"><h2>Pré-visualização</h2>@if(in_array($kind,['image','audio','video'],true))<a class="text-link" href="{{ $url }}" target="_blank" rel="noopener">Abrir prévia</a>@endif</div>
    @if($kind==='image')<div class="image-preview"><img src="{{ $url }}" alt="{{ $title }}"></div>
    @elseif($kind==='audio')<audio controls class="media-preview" preload="metadata" src="{{ $url }}">Seu navegador não suporta áudio.</audio>
    @elseif($kind==='video')<video controls class="media-preview" preload="metadata" src="{{ $url }}">Seu navegador não suporta vídeo.</video>
    @elseif(in_array($kind,['pdf','docx','pptx','text'],true))
        <div class="office-preview" data-file-preview data-kind="{{ $kind }}" data-src="{{ $url }}" data-title="{{ $title }}" data-preview-state="loading">
            <p class="preview-status help" role="status">Carregando pré-visualização…</p>
            <div class="preview-toolbar actions"></div><div class="preview-content"></div>
            <button class="btn preview-retry" type="button" hidden>Tentar novamente</button>
            <noscript><p class="help">Ative JavaScript para pré-visualizar este arquivo.</p></noscript>
        </div>
        @if(in_array($kind,['docx','pptx'],true))<p class="help">Prévia de leitura. Fontes, animações e alguns detalhes de diagramação podem variar; o arquivo original é preservado.</p>@endif
    @else<div class="empty">A prévia deste formato ainda não está disponível.</div>@endif
</section>
