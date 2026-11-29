<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Support\ChurchCalendar;
use App\Support\CommunityWall;
use App\Support\FilePreview;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class MuralController extends Controller
{
    public function index(Request $request, CommunityWall $wall, ChurchCalendar $calendar)
    {
        $data = $request->validate(['type' => ['nullable', Rule::in(array_keys(CommunityWall::TYPES))], 'search' => ['nullable', 'string', 'max:200']]);
        $type = $data['type'] ?? null;
        $search = trim($data['search'] ?? '');
        $entries = $wall->query($request->user(), $type, $search)->orderByDesc('pinned')->orderByDesc('feed_at')->orderByDesc('id')->paginate(12)->withQueryString();
        $today = CarbonImmutable::now(config('community.timezone'));
        $upcoming = $calendar->entries($request->user(), $today->startOfDay(), $today->addDays(14)->endOfDay())
            ->filter(fn ($entry) => $entry['starts_at']->gte($today))->take(4);

        return view('wall.index', compact('entries', 'type', 'search', 'upcoming'));
    }

    public function show(Request $request, Announcement $announcement)
    {
        abort_unless($request->user()->canManageContent() || ($announcement->published_at && $announcement->published_at->lte(now())), 403);
        return view('wall.show', compact('announcement'));
    }

    public function image(Request $request, Announcement $announcement)
    {
        abort_unless($request->user()->canManageContent() || ($announcement->published_at && $announcement->published_at->lte(now())), 403);
        abort_unless($announcement->cover_image_path && FilePreview::kind($announcement->cover_image_path) === 'image', 404);
        return FilePreview::response($announcement->cover_image_path);
    }

    public function create(Request $request)
    {
        return $this->form($request, new Announcement(['kind' => in_array($request->query('type'), array_keys(Announcement::KINDS), true) ? $request->query('type') : 'comunicado']));
    }

    public function edit(Request $request, Announcement $announcement)
    {
        return $this->form($request, $announcement);
    }

    private function form(Request $request, Announcement $announcement)
    {
        return view($request->header('X-Portal-Dialog') === '1' ? 'wall.dialog' : 'wall.form', compact('announcement'));
    }

    public function store(Request $request)
    {
        $post = $this->persist($request, new Announcement(['user_id' => $request->user()->id]));
        return $this->saved($request, $post);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->persist($request, $announcement);
        return $this->saved($request, $announcement);
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('wall.index')->with('status', 'Publicação arquivada.');
    }

    private function saved(Request $request, Announcement $post)
    {
        $request->session()->flash('status', 'Publicação salva.');
        $target = route('wall.show', $post, absolute: false);
        return $request->expectsJson() ? response()->json(['redirect' => $target]) : redirect($target);
    }

    private function persist(Request $request, Announcement $post): Announcement
    {
        $data = $this->validated($request, $post->exists ? $post : null);
        $newImage = null;
        try {
            if ($request->hasFile('cover_image')) {
                $newImage = $request->file('cover_image')->store('mural/portadas', 'local');
                if (! $newImage) throw new \RuntimeException('Image storage failed.');
                $data['cover_image_path'] = $newImage;
            } elseif ($request->boolean('remove_cover')) {
                $data['cover_image_path'] = null;
            }
            $post->fill($data)->save();
        } catch (\Throwable $exception) {
            if ($newImage) Storage::disk('local')->delete($newImage);
            throw $exception;
        }
        return $post;
    }

    private function validated(Request $request, ?Announcement $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'], 'body' => ['required', 'string', 'max:12000'],
            'kind' => ['required', Rule::in(array_keys(Announcement::KINDS))],
            'external_url' => ['nullable', 'url:http,https', 'max:2000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_cover' => ['sometimes', 'boolean'],
            'publish' => ['required', 'in:draft,published'], 'pinned' => ['sometimes', 'boolean'],
            'starts_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'ends_at' => ['nullable', 'date_format:Y-m-d\TH:i', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:240'],
        ]);
        if (! empty($data['ends_at']) && empty($data['starts_at'])) {
            throw \Illuminate\Validation\ValidationException::withMessages(['starts_at' => 'Informe o início da atividade.']);
        }
        return [
            'title' => $data['title'], 'body' => $data['body'], 'kind' => $data['kind'], 'external_url' => $data['external_url'] ?? null,
            'published_at' => $data['publish'] === 'published' ? ($post?->published_at ?? now()) : null,
            'pinned' => $request->boolean('pinned'), 'location' => $data['location'] ?? null,
            'starts_at' => empty($data['starts_at']) ? null : CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $data['starts_at'], config('community.timezone'))->setTimezone(config('app.timezone')),
            'ends_at' => empty($data['ends_at']) ? null : CarbonImmutable::createFromFormat('!Y-m-d\TH:i', $data['ends_at'], config('community.timezone'))->setTimezone(config('app.timezone')),
        ];
    }
}
