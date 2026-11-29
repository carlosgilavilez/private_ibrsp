<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Pedidos de oração - IBRSP</title>
    <style>
        @page { size:A4; margin:18mm 16mm; }
        * { box-sizing:border-box; }
        body { margin:0; color:#263329; font:11pt/1.55 "DejaVu Sans",Arial,sans-serif; }
        .report { max-width:790px; margin:auto; }
        .report-header { border-bottom:3px solid #43583d; padding-bottom:14px; margin-bottom:20px; }
        .logo { width:185px; height:auto; margin-bottom:14px; }
        h1 { font-size:23pt; line-height:1.25; color:#293d2b; margin:0 0 10px; }
        h2 { font-size:13pt; line-height:1.4; margin:0 0 7px; page-break-after:avoid; }
        p { margin:0 0 8px; }
        .meta,.audience,.footer { color:#656d67; font-size:9pt; }
        .prayer { padding:0 0 18px; margin-bottom:20px; border-bottom:1px solid #dcdedc; }
        .prayer-body { white-space:pre-wrap; overflow-wrap:anywhere; word-wrap:break-word; }
        .person { page-break-after:avoid; }
        .tags { color:#43583d; font-size:9pt; }
        .footer { margin-top:20px; }
        .empty { padding:24px; background:#f3f4f3; }
        .print-toolbar { display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; max-width:790px; margin:20px auto 28px; padding:16px; background:#edf0eb; border-radius:8px; }
        .print-toolbar a,.print-toolbar button { display:inline-flex; align-items:center; justify-content:center; min-height:44px; padding:10px 16px; border:1px solid #43583d; border-radius:6px; background:white; color:#293d2b; font:600 14px Arial,sans-serif; text-decoration:none; cursor:pointer; }
        .print-toolbar button { background:#43583d; color:white; }
        @media screen { body { background:#e9ece9; padding:18px; } .report { background:white; padding:32px; border-radius:8px; } }
        @media screen and (max-width:480px) { body { padding:12px; } .report { padding:24px 18px; } h1 { font-size:21pt; } .print-toolbar a,.print-toolbar button { flex:1 1 auto; } }
        @media print { .print-toolbar { display:none; } body { padding:0; background:white; } .report { max-width:none; margin:0; padding:0; border-radius:0; } }
    </style>
</head>
<body>
@unless($forPdf)
    <div class="print-toolbar"><a href="{{ $backUrl }}">{{ $backLabel }}</a><button type="button" onclick="window.print()">Imprimir / Salvar como PDF</button></div>
@endunless
<main class="report">
    <header class="report-header">
        @if($logo)<img class="logo" src="{{ $logo }}" alt="Igreja Batista Reformada de São Paulo">@endif
        <h1>Pedidos de oração</h1>
        <p>Igreja Batista Reformada de São Paulo</p>
        <p class="meta">{{ $statusLabel }} · {{ $prayers->count() }} {{ $prayers->count()===1 ? 'pedido' : 'pedidos' }}<br>Gerado em {{ $generatedAt->format('d/m/Y \à\s H:i') }} · Brasília</p>
        @foreach($filterLabels as $label)<p class="meta">{{ $label }}</p>@endforeach
    </header>
    @forelse($prayers as $prayer)
        <article class="prayer">
            <p class="audience">{{ $prayer->audience==='lideranca' ? 'Somente a liderança e o autor' : 'Compartilhado com os membros' }} · {{ $prayer->status==='respondido' ? 'Ação de graças' : 'Em oração' }}</p>
            <h2>{{ $prayer->subject }}</h2>
            <p class="person"><strong>Por quem orar:</strong> {{ $prayer->person }}</p>
            <p class="prayer-body">{{ $prayer->body }}</p>
            @if($prayer->categories)<p class="tags">{{ implode(' · ',$prayer->categories) }}</p>@endif
            <p class="meta">{{ $prayer->user?->name ?? 'Membro' }} · Pedido em {{ $prayer->created_at->format('d/m/Y') }}</p>
        </article>
    @empty
        <p class="empty">Nenhum pedido de oração neste filtro.</p>
    @endforelse
    <p class="footer">Área de membros - circulação restrita. Respeite a audiência indicada em cada pedido.</p>
</main>
</body>
</html>
