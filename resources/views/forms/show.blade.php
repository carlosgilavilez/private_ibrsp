<x-app-layout>
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('forms.index') }}">Formulários</a><span aria-hidden="true">/</span><span>{{ \App\Models\CommunityForm::CATEGORIES[$form->category] }}</span></nav>
    <div class="page-heading"><div><p class="eyebrow">{{ $form->isOpen() ? 'Recebendo respostas' : ($form->status==='rascunho' ? 'Rascunho · somente a liderança' : 'Respostas encerradas') }}</p><h1>{{ $form->title }}</h1>@if($form->closes_at)<p class="help">Prazo: {{ $form->closes_at->format('d/m/Y \à\s H:i') }} · Brasília</p>@endif</div><a class="btn" href="{{ route('forms.index') }}">Todos os formulários</a></div>
    @if(auth()->user()->canManageContent())<div class="actions" style="margin-bottom:24px"><a class="btn" href="{{ route('forms.edit',$form) }}">Editar formulário</a><a class="btn" href="{{ route('forms.responses',$form) }}">Consultar respostas · {{ $form->responses_count }}</a><form method="POST" action="{{ route('forms.destroy',$form) }}">@csrf @method('DELETE')<button class="btn btn-danger">Arquivar formulário</button></form></div>@endif
    <div class="stack form-card">
        @if($form->description)<section class="panel"><p class="prayer-body">{{ $form->description }}</p></section>@endif
        @if($form->attachments->isNotEmpty())<section class="panel stack"><h2>Arquivos de apoio</h2>@foreach($form->attachments as $attachment)<a class="btn" href="{{ route('forms.attachment',$attachment) }}"><x-icon name="file"/>Pré-visualizar {{ $attachment->original_name }}</a>@endforeach</section>@endif
        @if($response)<section class="panel"><h2>Sua resposta</h2><p class="help">Recebida em {{ $response->created_at->format('d/m/Y \à\s H:i') }}.</p>@include('forms.answers')</section>
        @elseif($form->isOpen())<form class="panel stack" method="POST" action="{{ route('forms.submit',$form) }}" enctype="multipart/form-data">@csrf
            <p class="help">Respondendo como <strong>{{ auth()->user()->name }}</strong>. As respostas são vistas por você e pela liderança. Os campos com * são obrigatórios.</p>
            @foreach($form->fields as $field)
                @if($field['type']==='checkboxes')<fieldset><legend class="form-label">{{ $field['label'] }}{{ $field['required'] ? ' *' : '' }}</legend><div class="stack">@foreach($field['options'] as $option)<label class="check-label"><input type="checkbox" name="answers[{{ $field['key'] }}][]" value="{{ $option }}" @checked(in_array($option,(array)old('answers.'.$field['key'],[])))>{{ $option }}</label>@endforeach</div></fieldset>
                @else<div class="field-wrap"><label for="{{ $field['key'] }}">{{ $field['label'] }}{{ $field['required'] ? ' *' : '' }}</label>
                    @if($field['type']==='textarea')<textarea class="field" id="{{ $field['key'] }}" name="answers[{{ $field['key'] }}]" maxlength="5000" @required($field['required'])>{{ old('answers.'.$field['key']) }}</textarea>
                    @elseif($field['type']==='select')<select class="field" id="{{ $field['key'] }}" name="answers[{{ $field['key'] }}]" @required($field['required'])><option value="">Selecione</option>@foreach($field['options'] as $option)<option value="{{ $option }}" @selected(old('answers.'.$field['key'])===$option)>{{ $option }}</option>@endforeach</select>
                    @elseif($field['type']==='file')<input class="field" id="{{ $field['key'] }}" name="answers[{{ $field['key'] }}]" type="file" accept=".pdf,.docx,.pptx,.jpg,.jpeg,.png,.webp,.mp3,.mp4,.txt,.csv" @required($field['required'])><p class="help">Máximo de 20 MB. O arquivo poderá ser pré-visualizado por você e pela liderança.</p>
                    @else<input class="field" id="{{ $field['key'] }}" name="answers[{{ $field['key'] }}]" type="{{ $field['type'] }}" value="{{ old('answers.'.$field['key']) }}" @if($field['type']==='text') maxlength="1000" @elseif($field['type']==='number') min="0" max="1000000" step="any" @endif @required($field['required'])>@endif
                </div>@endif
            @endforeach
            <button class="btn btn-primary">Enviar resposta</button>
        </form>@else<div class="empty">{{ $form->status==='rascunho' ? 'Este formulário ainda está em preparação. Abra as respostas na edição quando estiver pronto.' : 'Este formulário não está recebendo novas respostas.' }}</div>@endif
    </div>
</x-app-layout>
