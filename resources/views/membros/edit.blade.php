<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Diretório de membros</p><h1>Editar dados do membro</h1><p class="muted">Atualize as informações de {{ $membro->name }}.</p></div><a class="btn" href="{{ route('membros.index') }}">Voltar ao diretório</a></div>
    <form class="panel form-card form-grid" method="POST" action="{{ route('membros.update',$membro) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @foreach(['name'=>'Nome','email'=>'E-mail','telefone'=>'Telefone','aniversario'=>'Aniversário','endereco'=>'Endereço','profissao'=>'Profissão','filhos'=>'Família / filhos'] as $field=>$label)
            <div class="field-wrap {{ in_array($field,['endereco','filhos']) ? 'full' : '' }}"><label for="{{ $field }}">{{ $label }}</label><input class="field" id="{{ $field }}" name="{{ $field }}" type="{{ $field==='email' ? 'email' : 'text' }}" value="{{ old($field,$membro->$field) }}" maxlength="255" @required($field==='name')></div>
        @endforeach
        <div class="field-wrap full"><label for="foto">Foto do membro</label><input class="field" id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp"><p class="help">Escolha uma foto confirmada deste membro. Máximo de 2 MB.</p></div>
        <div class="actions full"><button class="btn btn-primary">Salvar alterações</button><a class="btn" href="{{ route('membros.index') }}">Cancelar</a></div>
    </form>
</x-app-layout>
