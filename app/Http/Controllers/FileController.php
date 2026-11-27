<?php
namespace App\Http\Controllers;

use App\Models\Arquivo;
use App\Support\FilePreview;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->query('category');
        $search = trim((string) $request->query('search'));
        $files = Arquivo::with('user')
            ->when(array_key_exists((string) $category, Arquivo::CATEGORIES), fn ($q) => $q->where('category', $category))
            ->when($search, fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', '%'.$search.'%')->orWhere('series', 'like', '%'.$search.'%')->orWhere('description', 'like', '%'.$search.'%')))
            ->latest()->paginate(12)->withQueryString();
        return view('files.index', compact('files', 'category', 'search'));
    }

    public function create(): View
    {
        return view('files.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $categories = $request->user()->canManageContent() ? array_keys(Arquivo::CATEGORIES) : ['comunhao'];
        $data = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'file' => ['required_without:external_url', 'nullable', 'file', 'mimes:'.FilePreview::UPLOAD_TYPES, 'max:20480'],
            'external_url' => ['required_without:file', 'nullable', 'url:http,https', 'max:2000'],
            'category' => ['required', Rule::in($categories)],
            'description' => ['nullable', 'string', 'max:3000'],
            'series' => ['nullable', 'string', 'max:200'],
            'speaker' => ['nullable', 'string', 'max:200'],
            'lesson_date' => ['nullable', 'date'],
            'downloads_enabled' => ['sometimes', 'boolean'],
            'download_roles' => ['nullable', 'array'],
            'download_roles.*' => [Rule::in(['Admin', 'Líder', 'Membro'])],
        ]);
        if ($request->hasFile('file') && $request->filled('external_url')) {
            return back()->withErrors(['file' => 'Escolha um arquivo ou um link, um de cada vez.'])->withInput();
        }
        $path = null;
        try {
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $path = $file->store('materiais', 'local');
                if (! $path) {
                    throw new \RuntimeException('Storage failure');
                }
            }
            Arquivo::create([
                'name' => $data['name'], 'description' => $data['description'] ?? null,
                'category' => $data['category'], 'series' => $data['series'] ?? null,
                'speaker' => $data['speaker'] ?? null, 'lesson_date' => $data['lesson_date'] ?? null,
                'external_url' => $data['external_url'] ?? null,
                'user_id' => $request->user()->id, 'disk' => 'local', 'path' => $path,
                'mime_type' => isset($file) ? $file->getMimeType() : null,
                'size' => isset($file) ? $file->getSize() : 0,
                'downloads_enabled' => $request->user()->canManageContent() ? $request->boolean('downloads_enabled', true) : true,
                'download_roles' => $request->user()->canManageContent() ? ($data['download_roles'] ?? null) : null,
            ]);
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::disk('local')->delete($path);
            }
            report($exception);
            return back()->withInput()->withErrors(['file' => 'Não foi possível salvar o material. Tente novamente.']);
        }
        return redirect()->route('files.index', ['category' => $data['category']])->with('status', 'Material adicionado à biblioteca.');
    }

    public function show(Arquivo $file): View
    {
        return view('files.show', compact('file'));
    }

    public function download(Request $request, Arquivo $file): StreamedResponse
    {
        abort_unless($file->canBeDownloadedBy($request->user()), 403);
        abort_unless($file->path && $file->disk === 'local' && Storage::disk('local')->exists($file->path), 404);
        $extension = pathinfo($file->path, PATHINFO_EXTENSION);
        $filename = \Illuminate\Support\Str::slug($file->name).'.'.$extension;
        return Storage::disk('local')->download($file->path, $filename, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function preview(Arquivo $file): BinaryFileResponse
    {
        abort_unless($file->path && $file->disk === 'local', 404);
        return FilePreview::response($file->path);
    }

    public function destroy(Request $request, Arquivo $file): RedirectResponse
    {
        abort_unless($file->canBeEditedBy($request->user()), 403);
        $file->delete();
        return redirect()->route('files.index')->with('status', 'Material arquivado.');
    }
}
