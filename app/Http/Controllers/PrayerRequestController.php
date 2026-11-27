<?php

namespace App\Http\Controllers;

use App\Models\PrayerRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PrayerRequestController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'em_oracao');
        $prayers = PrayerRequest::visibleTo($request->user())->with('user')->withCount('supporters')
            ->withExists(['supporters as is_supporting' => fn ($q) => $q->where('users.id', $request->user()->id)])
            ->when(in_array($status, ['em_oracao', 'respondido'], true), fn ($q) => $q->where('status', $status))
            ->latest()->paginate(12)->withQueryString();

        return view('prayers.index', compact('prayers', 'status'));
    }

    public function create(): View
    {
        return view('prayers.form', ['prayer' => new PrayerRequest(['audience' => 'lideranca', 'categories' => []])]);
    }

    public function store(Request $request): RedirectResponse
    {
        PrayerRequest::create($this->validated($request) + ['user_id' => $request->user()->id, 'status' => 'em_oracao']);
        return redirect()->route('prayers.index')->with('status', 'Pedido de oração compartilhado com o público escolhido.');
    }

    public function edit(Request $request, PrayerRequest $prayer): View
    {
        abort_unless($prayer->canBeEditedBy($request->user()), 403);
        return view('prayers.form', compact('prayer'));
    }

    public function update(Request $request, PrayerRequest $prayer): RedirectResponse
    {
        abort_unless($prayer->canBeEditedBy($request->user()), 403);
        $prayer->update($this->validated($request));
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
        ]);
    }
}
