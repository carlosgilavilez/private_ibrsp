<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'source_key', 'source_label', 'source_data', 'name', 'email', 'telefone', 'aniversario', 'endereco', 'profissao', 'filhos', 'foto', 'motivo_exclusao'];

    protected function casts(): array
    {
        return ['source_data' => 'array'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeDirectory($query)
    {
        return $query->where(fn ($query) => $query->whereNull('email')->orWhereNotIn('email', config('ibrsp.directory_hidden_emails', [])));
    }

    public function isAdministrator(): bool
    {
        return $this->user?->isAdministratorAccount() ?? false;
    }
}
