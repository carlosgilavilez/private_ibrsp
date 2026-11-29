<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Diretório de membros</p><h1>Editar dados do membro</h1><p class="muted">Atualize as informações de {{ $membro->name }}.</p></div><a class="btn" href="{{ route('membros.index') }}">Voltar ao diretório</a></div>
    @include('membros.fields')
</x-app-layout>
