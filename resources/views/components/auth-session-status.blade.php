@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'flash']) }}>
        {{ $status }}
    </div>
@endif
