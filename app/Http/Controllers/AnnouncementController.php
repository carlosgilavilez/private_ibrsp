<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $announcements = Announcement::visibleTo($request->user())->with('user')
            ->where('kind', 'comunicado')
            ->when($search, fn ($q) => $q->where(fn ($q) => $q->where('title', 'like', '%'.$search.'%')->orWhere('body', 'like', '%'.$search.'%')))
            ->orderByDesc('pinned')->latest('published_at')->paginate(10)->withQueryString();

        return view('announcements.index', compact('announcements', 'search'));
    }

    public function create(): View
    {
        return view('announcements.form', ['announcement' => new Announcement]);
    }

    public function store(Request $request): RedirectResponse
    {
        Announcement::create($this->validated($request) + ['user_id' => $request->user()->id]);
        return redirect()->route('announcements.index')->with('status', 'Comunicado salvo com sucesso.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->validated($request));
        return redirect()->route('announcements.index')->with('status', 'Comunicado atualizado.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        return redirect()->route('announcements.index')->with('status', 'Comunicado arquivado.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:12000'],
            'pinned' => ['sometimes', 'boolean'],
            'publish' => ['required', 'in:draft,published'],
        ]);
        return [
            'title' => $data['title'],
            'body' => $data['body'],
            'pinned' => $request->boolean('pinned'),
            'published_at' => $data['publish'] === 'published' ? now() : null,
        ];
    }
}
