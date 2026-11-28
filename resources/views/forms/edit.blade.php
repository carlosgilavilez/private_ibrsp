<x-app-layout>
    @php
        $locked = ($form->responses_count ?? 0) > 0;
        $initialFields = old('fields', array_map(fn($f)=>['label'=>$f['label'],'type'=>$f['type'],'required'=>$f['required'],'options'=>implode("\n",$f['options'] ?? [])], $form->fields ?? []));
    @endphp
    <nav class="breadcrumbs" aria-label="Caminho da página"><a href="{{ route('forms.index') }}">Participação em atividades</a><span aria-hidden="true">/</span><span>{{ $form->exists ? 'Editar' : 'Criar formulário' }}</span></nav>
    <div class="page-heading"><div><p class="eyebrow">Organização da comunidade</p><h1>{{ $form->exists ? 'Editar formulário' : 'Criar formulário' }}</h1><p class="muted">Prepare as perguntas e escolha quando receber as respostas.</p></div></div>
    <form class="stack form-card" method="POST" enctype="multipart/form-data" action="{{ $form->exists ? route('forms.update',$form) : route('forms.store') }}" x-data="formBuilder({{ \Illuminate\Support\Js::from($initialFields) }})">
        @csrf @if($form->exists) @method('PUT') @endif
        <section class="panel form-grid" aria-label="Informações do formulário">
            <div class="field-wrap full"><label for="title">Título</label><input class="field" id="title" name="title" required maxlength="200" value="{{ old('title',$form->title) }}"></div>
            <div class="field-wrap full"><label for="description">Descrição e orientações</label><textarea class="field" id="description" name="description" maxlength="5000">{{ old('description',$form->description) }}</textarea></div>
            <div class="field-wrap"><label for="category">Tipo de formulário</label><select class="field" id="category" name="category">@foreach(\App\Models\CommunityForm::CATEGORIES as $key=>$label)<option value="{{ $key }}" @selected(old('category',$form->category)===$key)>{{ $label }}</option>@endforeach</select></div>
            <div class="field-wrap"><label for="status">Situação</label><select class="field" id="status" name="status">@foreach(\App\Models\CommunityForm::STATUSES as $key=>$label)@if(!$locked || $key!=='rascunho')<option value="{{ $key }}" @selected(old('status',$form->status)===$key)>{{ $label }}</option>@endif @endforeach</select></div>
            <div class="field-wrap full"><label for="closes_at">Receber respostas até (opcional)</label><input class="field" id="closes_at" type="datetime-local" name="closes_at" value="{{ old('closes_at',$form->closes_at?->format('Y-m-d\TH:i')) }}"><p class="help">Horário de Brasília. Sem prazo, o formulário recebe respostas enquanto estiver aberto.</p></div>
        </section>
        <section class="stack" aria-labelledby="questions-title">
            <div class="section-heading form-builder-heading"><h2 id="questions-title">Perguntas</h2>@if(!$locked)<button class="btn" type="button" @click="participationTemplate()">Usar modelo de participação</button>@endif</div>
            <p class="help">O nome e a conta do membro são registrados com a resposta.</p>
            @if($locked)<div class="panel"><p class="muted">As perguntas são preservadas porque este formulário já recebeu respostas.</p><ol class="question-summary">@foreach($form->fields as $field)<li>{{ $field['label'] }} · {{ \App\Models\CommunityForm::FIELD_TYPES[$field['type']] }}</li>@endforeach</ol></div>
            @else
                <template x-for="(field,index) in fields" :key="field.uid"><div class="panel form-grid">
                    <div class="field-wrap full"><label :for="'question-'+index" x-text="'Pergunta '+(index+1)"></label><input class="field" :id="'question-'+index" :name="'fields['+index+'][label]'" x-model="field.label" required maxlength="200"></div>
                    <div class="field-wrap"><label :for="'type-'+index">Formato da resposta</label><select class="field" :id="'type-'+index" :name="'fields['+index+'][type]'" x-model="field.type">@foreach(\App\Models\CommunityForm::FIELD_TYPES as $type=>$label)<option value="{{ $type }}">{{ $label }}</option>@endforeach</select></div>
                    <div class="field-wrap"><label class="check-label"><input type="hidden" :name="'fields['+index+'][required]'" value="0"><input type="checkbox" :name="'fields['+index+'][required]'" value="1" x-model="field.required">Resposta obrigatória</label></div>
                    <div class="field-wrap full" x-show="['select','checkboxes'].includes(field.type)"><label :for="'options-'+index">Opções, uma por linha</label><textarea class="field" :id="'options-'+index" :name="'fields['+index+'][options]'" x-model="field.options" maxlength="6000"></textarea></div>
                    <div class="actions full"><button class="btn" type="button" @click="move(index,-1)" :disabled="index===0" :aria-label="'Mover pergunta '+(index+1)+' para cima'">Subir</button><button class="btn" type="button" @click="move(index,1)" :disabled="index===fields.length-1" :aria-label="'Mover pergunta '+(index+1)+' para baixo'">Descer</button><button class="btn btn-danger" type="button" @click="fields.splice(index,1)" :disabled="fields.length===1">Remover pergunta</button></div>
                </div></template>
                <button class="btn" type="button" @click="add()" :disabled="fields.length>=30">Adicionar pergunta</button>
            @endif
        </section>
        <section class="panel stack"><h2>Arquivos de apoio</h2><p class="help">Os membros poderão pré-visualizar os arquivos ao abrir o formulário.</p>
            @if($form->exists)@foreach($form->attachments as $attachment)<a class="text-link" href="{{ route('forms.attachment',$attachment) }}">Pré-visualizar {{ $attachment->original_name }}</a>@endforeach @endif
            <div class="field-wrap"><label for="attachments">Adicionar arquivos (opcional)</label><input class="field" id="attachments" type="file" name="attachments[]" multiple accept=".pdf,.docx,.pptx,.jpg,.jpeg,.png,.webp,.mp3,.mp4,.txt,.csv"><p class="help">Até 5 arquivos por envio, com no máximo 20 MB cada. PDF, DOCX, PPTX, imagens, MP3, MP4, TXT e CSV.</p></div>
        </section>
        <p class="help">O formulário fica disponível somente na área autenticada. Respostas e seus anexos são vistos pelo próprio membro e pela liderança.</p>
        <div class="actions"><button class="btn btn-primary">Salvar formulário</button><a class="btn" href="{{ route('forms.index') }}">Cancelar</a></div>
        <noscript><p class="error-summary">Ative JavaScript para organizar as perguntas do formulário.</p></noscript>
    </form>
</x-app-layout>
