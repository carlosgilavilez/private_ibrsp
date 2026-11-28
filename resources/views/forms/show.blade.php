<x-app-layout>
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('forms.index') }}">Participação em atividades</a><span aria-hidden="true">/</span><span>{{ \App\Models\CommunityForm::CATEGORIES[$form->category] }}</span></nav>
    <div class="page-heading"><div><p class="eyebrow">{{ $form->isOpen() ? 'Recebendo respostas' : ($form->status==='rascunho' ? 'Rascunho · somente a liderança' : 'Respostas encerradas') }}</p><h1>{{ $form->title }}</h1>@if($form->closes_at)<p class="help">Prazo: {{ $form->closes_at->format('d/m/Y \à\s H:i') }} · Brasília</p>@endif</div><a class="btn" href="{{ route('forms.index') }}">Voltar às atividades</a></div>
    @if(auth()->user()->canManageContent())<div class="actions" style="margin-bottom:24px"><a class="btn" href="{{ route('forms.edit',$form) }}">Editar formulário</a><a class="btn" href="{{ route('forms.responses',$form) }}">Consultar respostas · {{ $form->responses_count }}</a><form method="POST" action="{{ route('forms.destroy',$form) }}">@csrf @method('DELETE')<button class="btn btn-danger">Arquivar formulário</button></form></div>@endif
    @include('forms.participation')
</x-app-layout>
