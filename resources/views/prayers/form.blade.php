<x-app-layout>
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('prayers.index') }}">Orações</a><span aria-hidden="true">/</span><span>{{ $prayer->exists ? 'Editar pedido' : 'Enviar pedido' }}</span></nav>
    <div class="page-heading"><div><p class="eyebrow">Oração</p><h1>{{ $prayer->exists ? 'Editar pedido' : 'Compartilhar um pedido' }}</h1><p class="muted">Escolha com quem deseja compartilhar seu motivo de oração.</p></div><a class="btn" href="{{ route('prayers.index') }}">Voltar aos pedidos</a></div>
    @include('prayers.fields')
</x-app-layout>
