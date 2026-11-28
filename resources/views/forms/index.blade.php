<x-app-layout>
    <div class="page-heading"><div><p class="eyebrow">Vida em comunidade</p><h1>Participação em atividades</h1><p class="muted">Inscrições, confirmações e formulários para participar da vida da igreja.</p></div>
        @if(auth()->user()->canManageContent())<a class="btn btn-primary" href="{{ route('forms.create') }}"><x-icon name="plus"/>Criar formulário</a>@endif
    </div>
    <div class="forms-grid">
        @foreach($forms as $form)<article class="form-tile"><span class="module-icon"><x-icon name="file"/></span><div class="actions"><span class="badge">{{ \App\Models\CommunityForm::CATEGORIES[$form->category] }}</span><span class="badge {{ $form->status==='rascunho' ? 'badge-private' : '' }}">{{ $form->isOpen() ? 'Aberto' : ($form->status==='rascunho' ? 'Rascunho' : 'Encerrado') }}</span></div><h2>{{ $form->title }}</h2><p class="muted">{{ Str::limit($form->description,180) }}</p>
            @if($form->closes_at)<p class="help">Prazo: {{ $form->closes_at->format('d/m/Y \à\s H:i') }} · Brasília</p>@endif
            <div class="card-actions"><a class="btn btn-primary" data-portal-form href="{{ route('forms.show',$form) }}">{{ $form->isOpen() ? 'Participar' : 'Consultar atividade' }}</a>@if(auth()->user()->canManageContent())<a class="btn" href="{{ route('forms.responses',$form) }}">Respostas · {{ $form->responses_count }}</a>@endif</div></article>@endforeach
    </div>
    @if($forms->isEmpty())<div class="panel" style="margin-top:22px"><h2>Participação nas atividades</h2><p class="muted" style="margin-top:10px">Os próximos formulários de inscrição, cadastro e participação aparecerão aqui quando a liderança os publicar.</p>@if(auth()->user()->canManageContent())<p class="help">Crie as perguntas ou comece com o modelo de participação. Salve um rascunho para revisar antes de abrir as respostas.</p>@endif</div>@endif
    <div class="pagination">{{ $forms->links() }}</div>
</x-app-layout>
