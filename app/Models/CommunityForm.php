<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommunityForm extends Model
{
    use SoftDeletes;

    public const CATEGORIES = ['participacao' => 'Participação em atividades', 'cadastro' => 'Cadastro e informações', 'pesquisa' => 'Pesquisa', 'outro' => 'Outros'];
    public const STATUSES = ['rascunho' => 'Rascunho', 'aberto' => 'Aberto', 'encerrado' => 'Encerrado'];
    public const FIELD_TYPES = ['text' => 'Resposta curta', 'textarea' => 'Resposta longa', 'select' => 'Uma opção', 'checkboxes' => 'Várias opções', 'number' => 'Número', 'date' => 'Data', 'file' => 'Arquivo'];

    protected $fillable = ['user_id', 'title', 'description', 'category', 'status', 'fields', 'closes_at'];

    protected function casts(): array
    {
        return ['fields' => 'array', 'closes_at' => 'datetime'];
    }

    public function responses()
    {
        return $this->hasMany(FormResponse::class);
    }

    public function attachments()
    {
        return $this->hasMany(FormAttachment::class)->whereNull('form_response_id');
    }

    public function scopeVisibleTo(Builder $query, User $user): void
    {
        if (! $user->canManageContent()) {
            $query->whereIn('status', ['aberto', 'encerrado']);
        }
    }

    public function canBeViewedBy(User $user): bool
    {
        return ! $this->trashed() && ($user->canManageContent() || in_array($this->status, ['aberto', 'encerrado'], true));
    }

    public function isOpen(): bool
    {
        return ! $this->trashed() && $this->status === 'aberto' && (! $this->closes_at || $this->closes_at->isFuture());
    }
}
