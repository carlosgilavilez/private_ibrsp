<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Database\Factories\UserFactory; // Comentado por el usuario para desbloquear artisan
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'foto',
        'telefone',
        'aniversario',
        'endereco',
        'profissao',
        'filhos',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdministrator(): bool
    {
        return $this->hasAnyRole(['Admin', 'Administrador']);
    }

    public function canManageContent(): bool
    {
        return $this->hasAnyRole(['Admin', 'Administrador', 'Líder', 'Lider']);
    }

    public function scopeDirectory($query)
    {
        return $query->whereNotIn('email', config('ibrsp.directory_hidden_emails', []))
            ->whereHas('roles', fn ($q) => $q->whereIn('name', ['Membro', 'Miembro', 'Admin', 'Administrador', 'Líder', 'Lider']));
    }

    public function scopeAdministrators($query)
    {
        return $query->whereHas('roles', fn ($q) => $q->whereIn('name', ['Admin', 'Administrador']));
    }
}
