<?php

namespace App\Http\Controllers;

use App\Models\PrayerRequest;
use App\Support\PrayerPdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PrayerRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $this->statusFilter($request);
        $prayers = $this->visibleRequests($request, $status)->withCount('supporters')
            ->withExists(['supporters as is_supporting' => fn ($q) => $q->where('users.id', $request->user()->id)])
            ->paginate(12)->withQueryString();

        return view('prayers.index', compact('prayers', 'status'));
    }

    public function print(Request $request): View
    {
        return view('prayers.report', $this->reportData($request) + ['forPdf' => false]);
    }

    public function received(Request $request): View
    {
        $filters = $this->receivedFilters($request);
        $prayers = $this->receivedRequests($request, $filters)->paginate(12)->withQueryString();

        return view('prayers.received', compact('prayers', 'filters'));
    }

    public function pdf(Request $request, PrayerPdf $pdf): Response
    {
        $data = $this->reportData($request);
        if (! extension_loaded('gd')) {
            $data['logo'] = null;
        }
        $html = view('prayers.report', $data + ['forPdf' => true])->render();

        return response($pdf->render($html), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="pedidos-de-oracao-'.$data['generatedAt']->format('Y-m-d').'.pdf"',
        ]);
    }

    private function statusFilter(Request $request): string
    {
        $status = $request->query('status', 'em_oracao');
        return in_array($status, ['em_oracao', 'respondido', 'todos'], true) ? $status : 'em_oracao';
    }

    private function visibleRequests(Request $request, string $status): Builder
    {
        return PrayerRequest::visibleTo($request->user())->with('user')
            ->when($status !== 'todos', fn ($query) => $query->where('status', $status))
            ->latest();
    }

    private function reportData(Request $request): array
    {
        $received = $request->routeIs('prayers.received.*');
        $filters = $received ? $this->receivedFilters($request) : [];
        $status = $filters['status'] ?? $this->statusFilter($request);
        $logo = public_path('images/logo-ibrsp.png');

        return [
            'prayers' => ($received ? $this->receivedRequests($request, $filters) : $this->visibleRequests($request, $status))->get(),
            'status' => $status,
            'statusLabel' => ['em_oracao' => 'Em oração', 'respondido' => 'Ações de graças', 'todos' => 'Todos os pedidos'][$status],
            'backUrl' => $received ? route('prayers.received', $filters) : route('prayers.index', ['status' => $status]),
            'backLabel' => $received ? 'Voltar aos pedidos recebidos' : 'Voltar a Orações',
            'filterLabels' => $received ? array_filter([
                $filters['search'] !== '' ? 'Busca: '.$filters['search'] : null,
                ['lideranca' => 'Somente a liderança e o autor', 'membros' => 'Compartilhado com os membros'][$filters['audience']] ?? null,
            ]) : [],
            'generatedAt' => now()->timezone('America/Sao_Paulo'),
            'logo' => is_file($logo) ? 'data:image/png;base64,'.base64_encode(file_get_contents($logo)) : null,
        ];
    }

    private function receivedFilters(Request $request): array
    {
        abort_unless($request->user()->canManageContent(), 403);
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'status' => ['nullable', Rule::in(['todos', 'em_oracao', 'respondido'])],
            'audience' => ['nullable', Rule::in(['todos', 'lideranca', 'membros'])],
        ], [], ['search' => 'busca', 'status' => 'situação', 'audience' => 'compartilhamento']);

        return [
            'search' => trim($data['search'] ?? ''),
            'status' => $data['status'] ?? 'todos',
            'audience' => $data['audience'] ?? 'todos',
        ];
    }

    private function receivedRequests(Request $request, array $filters): Builder
    {
        return $this->visibleRequests($request, $filters['status'])
            ->when($filters['audience'] !== 'todos', fn ($query) => $query->where('audience', $filters['audience']))
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $term = '%'.$filters['search'].'%';
                $query->where(fn ($q) => $q->where('subject', 'like', $term)->orWhere('person', 'like', $term)
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $term)));
            })->latest('id');
    }

    public function create(Request $request): View
    {
        return view($request->header('X-Portal-Dialog') === '1' ? 'prayers.dialog' : 'prayers.form', ['prayer' => new PrayerRequest(['audience' => 'lideranca', 'categories' => []])]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        PrayerRequest::create($this->validated($request) + ['user_id' => $request->user()->id, 'status' => 'em_oracao']);
        if ($request->expectsJson()) {
            $request->session()->flash('status', 'Pedido de oração compartilhado com o público escolhido.');
            return response()->json(['redirect' => route('prayers.index')]);
        }
        return redirect()->route('prayers.index')->with('status', 'Pedido de oração compartilhado com o público escolhido.');
    }

    public function edit(Request $request, PrayerRequest $prayer): View
    {
        abort_unless($prayer->canBeEditedBy($request->user()), 403);
        return view($request->header('X-Portal-Dialog') === '1' ? 'prayers.dialog' : 'prayers.form', compact('prayer'));
    }

    public function update(Request $request, PrayerRequest $prayer): RedirectResponse|JsonResponse
    {
        abort_unless($prayer->canBeEditedBy($request->user()), 403);
        $prayer->update($this->validated($request));
        if ($request->expectsJson()) {
            $request->session()->flash('status', 'Pedido de oração atualizado.');
            return response()->json(['redirect' => route('prayers.index')]);
        }
        return redirect()->route('prayers.index')->with('status', 'Pedido de oração atualizado.');
    }

    public function status(Request $request, PrayerRequest $prayer): RedirectResponse
    {
        abort_unless($prayer->canBeEditedBy($request->user()), 403);
        $prayer->update($request->validate(['status' => ['required', Rule::in(['em_oracao', 'respondido'])]]));
        return back()->with('status', 'Situação do pedido atualizada.');
    }

    public function support(Request $request, PrayerRequest $prayer): RedirectResponse
    {
        abort_unless($prayer->canBeViewedBy($request->user()), 403);
        if ($request->boolean('support')) {
            $prayer->supporters()->syncWithoutDetaching([$request->user()->id]);
        } else {
            $prayer->supporters()->detach($request->user()->id);
        }
        return back()->with('status', 'Sua participação foi atualizada.');
    }

    public function destroy(Request $request, PrayerRequest $prayer): RedirectResponse
    {
        abort_unless($prayer->canBeEditedBy($request->user()), 403);
        $prayer->delete();
        return redirect()->route('prayers.index')->with('status', 'Pedido arquivado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'person' => ['required', 'string', 'max:150'],
            'categories' => ['required', 'array', 'min:1', 'max:9'],
            'categories.*' => ['required', Rule::in(PrayerRequest::CATEGORIES)],
            'body' => ['required', 'string', 'max:5000'],
            'audience' => ['required', Rule::in(['lideranca', 'membros'])],
        ], [
            'categories.required' => 'Escolha pelo menos um motivo de oração.',
            'categories.min' => 'Escolha pelo menos um motivo de oração.',
        ], [
            'subject' => 'título do pedido', 'person' => 'por quem vamos orar',
            'categories' => 'motivos de oração', 'categories.*' => 'motivo de oração',
            'body' => 'conteúdo do pedido', 'audience' => 'quem pode ver o pedido',
        ]);
    }
}
