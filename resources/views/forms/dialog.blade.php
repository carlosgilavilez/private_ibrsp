<section data-portal-dialog-content data-dialog-title="{{ $form->title }}">
    <div class="dialog-intro"><span class="badge">{{ $form->isOpen() ? 'Recebendo inscrições' : ($form->status==='rascunho' ? 'Rascunho · somente a liderança' : 'Respostas encerradas') }}</span>
        @if($form->closes_at)<p class="help">Prazo: {{ $form->closes_at->format('d/m/Y \à\s H:i') }} · Brasília</p>@endif
    </div>
    @include('forms.participation')
</section>
