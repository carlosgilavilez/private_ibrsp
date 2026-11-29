<form data-portal-dialog-form class="panel form-card form-grid" method="POST" action="{{ route('membros.update',$membro) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="return_to" value="{{ $destination }}">
    @foreach(['name'=>'Nome','email'=>'E-mail','telefone'=>'Telefone','aniversario'=>'Aniversário','endereco'=>'Endereço','profissao'=>'Profissão','filhos'=>'Família / filhos'] as $field=>$label)
        <div class="field-wrap {{ in_array($field,['endereco','filhos']) ? 'full' : '' }}"><label for="{{ $field }}">{{ $label }}</label><input class="field" id="{{ $field }}" name="{{ $field }}" type="{{ $field==='email' ? 'email' : 'text' }}" value="{{ old($field,$membro->$field) }}" maxlength="255" @required($field==='name')></div>
    @endforeach
    <div class="field-wrap full"><label for="foto">Foto do membro</label>@if($membro->foto && Storage::disk('local')->exists('membros/'.basename($membro->foto)))<img class="member-edit-photo" src="{{ route('membros.photo',$membro) }}" alt="Foto atual do membro" width="88" height="88">@endif<input class="field" id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp"><p class="help">Escolha uma foto confirmada deste membro. Máximo de 2 MB.</p></div>
    <div class="actions full"><button class="btn btn-primary">Salvar alterações</button><a data-portal-dialog-dismiss class="btn" href="{{ $destination }}">Cancelar</a></div>
</form>
