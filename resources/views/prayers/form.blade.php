<x-app-layout>
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('forms.index') }}">Formulários</a><span aria-hidden="true">/</span><a href="{{ route('prayers.index') }}">Orações</a></nav>
    <div class="page-heading"><div><p class="eyebrow">Oração</p><h1>{{ $prayer->exists ? 'Editar pedido' : 'Compartilhar um pedido' }}</h1><p class="muted">Escolha com quem deseja compartilhar seu motivo de oração.</p></div><a class="btn" href="{{ route('prayers.index') }}">Voltar aos pedidos</a></div>
    <form class="panel form-card form-grid" method="POST" action="{{ $prayer->exists ? route('prayers.update',$prayer) : route('prayers.store') }}">
@csrf @if($prayer->exists) @method('PUT') @endif
        <div class="field-wrap full"><label for="subject">Título do pedido</label><input class="field" id="subject" name="subject" value="{{ old('subject',$prayer->subject) }}" required maxlength="150"></div>
        <div class="field-wrap full"><label for="person">Por quem vamos orar?</label><input class="field" id="person" name="person" value="{{ old('person',$prayer->person) }}" required maxlength="150"></div>
        <fieldset class="full"><legend class="form-label">Motivos de oração</legend><div class="checkbox-grid">
@foreach(\App\Models\PrayerRequest::CATEGORIES as $category)<label class="check-label"><input type="checkbox" name="categories[]" value="{{ $category }}" @checked(in_array($category,old('categories',$prayer->categories ?? [])))>{{ $category }}</label>
@endforeach</div></fieldset>
        <div class="field-wrap full"><label for="body">Conte um pouco mais</label><textarea class="field" id="body" name="body" required maxlength="5000">{{ old('body',$prayer->body) }}</textarea><p class="help">Ao mencionar outra pessoa, compartilhe apenas as informações que ela autorizou.</p></div>
        <div class="field-wrap full"><label for="audience">Quem pode ver este pedido?</label><select class="field" id="audience" name="audience"><option value="lideranca" @selected(old('audience',$prayer->audience)==='lideranca')>Somente a liderança e eu</option><option value="membros" @selected(old('audience',$prayer->audience)==='membros')>Todos os membros autenticados</option></select><p class="help">O pedido não é publicado no site aberto da igreja.</p></div>
        <div class="actions full"><button class="btn btn-primary">{{ $prayer->exists ? 'Salvar pedido' : 'Compartilhar pedido' }}</button><a class="btn" href="{{ route('prayers.index') }}">Cancelar</a></div>
    </form>
</x-app-layout>
