<dl class="response-answers">
    @foreach($form->fields as $field)<div><dt>{{ $field['label'] }}</dt><dd>
        @if($field['type']==='file')
            @forelse($response->attachments->where('field_key',$field['key']) as $attachment)<a class="text-link" href="{{ route('forms.attachment',$attachment) }}">Pré-visualizar {{ $attachment->original_name }}</a>@empty<span class="muted">Não informado</span>@endforelse
        @else @php($answer=$response->answers[$field['key']] ?? null) {{ is_array($answer) ? implode(', ',$answer) : ($answer ?? 'Não informado') }} @endif
    </dd></div>@endforeach
</dl>
