<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Comunicados</p><h1>{{ $announcement->exists ? 'Editar comunicado' : 'Novo comunicado' }}</h1></div><a class="btn" href="{{ route('announcements.index') }}">Voltar aos comunicados</a></div>
    <form class="panel form-card form-grid" method="POST" action="{{ $announcement->exists ? route('announcements.update',$announcement) : route('announcements.store') }}">
@csrf @if($announcement->exists) @method('PUT') @endif
        <div class="field-wrap full"><label for="title">Título</label><input class="field" id="title" name="title" value="{{ old('title',$announcement->title) }}" maxlength="200" required></div>
        <div class="field-wrap full"><label for="body">Comunicado</label><textarea class="field" id="body" name="body" style="min-height:260px" maxlength="12000" required>{{ old('body',$announcement->body) }}</textarea></div>
        <div class="field-wrap"><label for="publish">Publicação</label><select class="field" id="publish" name="publish"><option value="published" @selected(old('publish',$announcement->published_at || !$announcement->exists ? 'published' : 'draft')==='published')>Publicar para os membros</option><option value="draft" @selected(old('publish',$announcement->published_at || !$announcement->exists ? 'published' : 'draft')==='draft')>Salvar como rascunho</option></select></div>
        <label class="check-label"><input type="checkbox" name="pinned" value="1" @checked(old('pinned',$announcement->pinned))>Destacar no início</label>
        <div class="actions full"><button class="btn btn-primary">Salvar comunicado</button><a class="btn" href="{{ route('announcements.index') }}">Cancelar</a></div>
    </form>
</x-app-layout>
