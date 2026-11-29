<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Announcement extends Model
{
    use SoftDeletes;

    public const KINDS = ['comunicado' => 'Comunicados', 'atividade' => 'Atividades', 'culto' => 'Cultos e pregações', 'link' => 'Links'];

    protected $fillable = ['user_id', 'title', 'body', 'pinned', 'published_at', 'kind', 'external_url', 'cover_image_path', 'starts_at', 'ends_at', 'location'];

    protected function casts(): array
    {
        return ['pinned' => 'boolean', 'published_at' => 'datetime', 'starts_at' => 'datetime', 'ends_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->canManageContent()) {
            $query->whereNotNull('published_at')->where('published_at', '<=', now());
        }
    }
}
