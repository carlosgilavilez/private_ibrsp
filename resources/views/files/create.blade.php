<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Biblioteca</p><h1>Adicionar material</h1><p class="muted">Compartilhe um arquivo ou indique um link para a comunidade.</p></div><a class="btn" href="{{ route('files.index') }}">Voltar à biblioteca</a></div>
    <form class="panel form-card form-grid" method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="field-wrap full"><label for="name">Título do material</label><input class="field" id="name" name="name" value="{{ old('name') }}" maxlength="200" required></div>
        <div class="field-wrap"><label for="category">Área</label><select class="field" id="category" name="category">
@foreach(\App\Models\Arquivo::CATEGORIES as $key=>$label)
@if(auth()->user()->canManageContent() || $key==='comunhao')<option value="{{ $key }}" @selected(old('category',request('category','ebd'))===$key)>{{ $label }}</option>
@endif
@endforeach</select></div>
        <div class="field-wrap"><label for="series">Série ou curso (opcional)</label><input class="field" id="series" name="series" value="{{ old('series') }}" maxlength="200"></div>
        <div class="field-wrap"><label for="lesson_date">Data da aula (opcional)</label><input class="field" id="lesson_date" name="lesson_date" type="date" value="{{ old('lesson_date') }}"></div>
        <div class="field-wrap"><label for="speaker">Professor ou pregador (opcional)</label><input class="field" id="speaker" name="speaker" value="{{ old('speaker') }}" maxlength="200"></div>
        <div class="field-wrap full"><label for="description">Descrição (opcional)</label><textarea class="field" id="description" name="description" maxlength="3000">{{ old('description') }}</textarea></div>
        <div class="field-wrap full"><label for="file">Arquivo</label><input class="field" type="file" id="file" name="file" accept=".pdf,.docx,.pptx,.jpg,.jpeg,.png,.webp,.mp3,.mp4,.txt,.csv"><p class="help">PDF, DOCX, PPTX, imagem, MP3, MP4, TXT ou CSV, com pré-visualização. Máximo de 20 MB. Para DOC ou PPT antigos, salve uma cópia em DOCX, PPTX ou PDF.</p></div>
        <div class="field-wrap full"><label for="external_url">Ou um link</label><input class="field" type="url" id="external_url" name="external_url" value="{{ old('external_url') }}" placeholder="https://" maxlength="2000"><p class="help">Use um arquivo ou um link. Links externos mantêm as permissões do serviço de origem.</p></div>
        @if(auth()->user()->canManageContent())<fieldset class="full"><legend class="form-label">Downloads</legend><input type="hidden" name="downloads_enabled" value="0"><label class="check-label"><input type="checkbox" name="downloads_enabled" value="1" @checked(old('downloads_enabled','1')==='1')>Permitir download do arquivo</label><p class="help">Se não selecionar um perfil abaixo, o download fica disponível a todos os membros autenticados.</p><div class="checkbox-grid" style="margin-top:12px">
@foreach(['Membro','Líder','Admin'] as $role)<label class="check-label"><input type="checkbox" name="download_roles[]" value="{{ $role }}" @checked(in_array($role,old('download_roles',[])))>{{ $role }}</label>
@endforeach</div></fieldset>
@endif
        <div class="full actions"><button class="btn btn-primary" type="submit">Adicionar à biblioteca</button><a class="btn" href="{{ route('files.index') }}">Cancelar</a></div>
    </form>
</x-app-layout>
