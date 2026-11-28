<x-app-layout>
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('forms.index') }}">Participação em atividades</a><span aria-hidden="true">/</span><a href="{{ route('forms.show',$attachment->form) }}">{{ $attachment->form->title }}</a></nav>
    <div class="page-heading"><div><p class="eyebrow">{{ $attachment->form_response_id ? 'Arquivo da resposta · acesso restrito' : 'Arquivo de apoio' }}</p><h1>{{ $attachment->original_name }}</h1></div><a class="btn" href="{{ route('forms.download',$attachment) }}">Baixar original</a></div>
    <x-file-preview :path="$attachment->path" :url="route('forms.preview',$attachment)" :title="$attachment->original_name"/>
</x-app-layout>
