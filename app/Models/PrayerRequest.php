<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PrayerRequest extends Model
{
    use SoftDeletes;

    public const CATEGORIES = ['Salvação', 'Ação de graças', 'Vida espiritual', 'Leitura bíblica', 'Culto doméstico', 'Saúde', 'Trabalho', 'Família', 'Outros'];

    protected $fillable = ['user_id', 'subject', 'person', 'categories', 'body', 'audience', 'status'];

    protected function casts(): array
    {
        return ['categories' => 'array'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function supporters()
    {
        return $this->belongsToMany(User::class, 'prayer_supports')->withTimestamps();
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->canManageContent()) {
            $query->where(fn (Builder $q) => $q->where('audience', 'membros')->orWhere('user_id', $user->id));
        }
    }

    public function canBeViewedBy(User $user): bool
    {
        return $user->canManageContent() || $this->user_id === $user->id || $this->audience === 'membros';
    }

    public function canBeEditedBy(User $user): bool
    {
        return $user->canManageContent() || $this->user_id === $user->id;
    }
}
