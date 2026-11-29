<?php

namespace App\Support;

use App\Models\Announcement;
use App\Models\Arquivo;
use App\Models\CommunityForm;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class CommunityWall
{
    public const TYPES = ['comunicado' => 'Comunicados', 'atividade' => 'Atividades', 'culto' => 'Cultos e pregações', 'biblioteca' => 'Biblioteca', 'link' => 'Links'];

    public function query(User $user, ?string $type = null, string $search = ''): Builder
    {
        $posts = Announcement::visibleTo($user)->selectRaw("id, 'announcement' as source, kind, title, body, pinned, COALESCE(published_at, created_at) as feed_at, published_at, external_url, starts_at, ends_at, location, cover_image_path as image_path");
        $materials = Arquivo::query()->selectRaw("id, 'file' as source, CASE WHEN category = 'pregacoes' THEN 'culto' ELSE 'biblioteca' END as kind, name as title, description as body, 0 as pinned, created_at as feed_at, created_at as published_at, external_url, NULL as starts_at, NULL as ends_at, NULL as location, CASE WHEN mime_type LIKE 'image/%' THEN path ELSE NULL END as image_path")
            ->whereNotExists(function ($query) use ($user) {
                $query->selectRaw('1')->from('announcements')->whereNull('announcements.deleted_at')
                    ->where(fn ($q) => $q->whereColumn('announcements.external_url', 'files.external_url')->orWhereColumn('announcements.cover_image_path', 'files.path'));
                if (! $user->canManageContent()) {
                    $query->whereNotNull('announcements.published_at')->where('announcements.published_at', '<=', now());
                }
            });
        // Only the public description of an activity belongs on the wall, never its responses or attachments.
        $activities = CommunityForm::query()->whereIn('status', ['aberto', 'encerrado'])
            ->selectRaw("id, 'form' as source, 'atividade' as kind, title, description as body, 0 as pinned, created_at as feed_at, created_at as published_at, NULL as external_url, NULL as starts_at, NULL as ends_at, NULL as location, NULL as image_path");

        return DB::query()->fromSub($posts->unionAll($materials)->unionAll($activities)->toBase(), 'wall')
            ->when($type, fn ($q) => $q->where('kind', $type))
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('title', 'like', '%'.$search.'%')->orWhere('body', 'like', '%'.$search.'%')));
    }
}
