<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Arquivo extends Model
{
    use HasFactory, SoftDeletes;

    public const CATEGORIES = ['ebd' => 'Escola Bíblica Dominical', 'oracao' => 'Reuniões de oração', 'documentos' => 'Documentos da igreja', 'pregacoes' => 'Pregações e áudios', 'comunhao' => 'Comunhão'];

    /**
     * The database table associated with the model.
     *
     * @var string
     */
    protected $table = 'files';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'path',
        'size',
        'mime_type',
        'disk',
        'category',
        'series',
        'speaker',
        'lesson_date',
        'external_url',
        'downloads_enabled',
        'download_roles',
    ];

    /**
     * Get the user that uploaded the file.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return ['lesson_date' => 'date', 'downloads_enabled' => 'boolean', 'download_roles' => 'array'];
    }

    public function canBeEditedBy(User $user): bool
    {
        return $user->canManageContent() || ($this->category === 'comunhao' && $this->user_id === $user->id);
    }

    public function canBeDownloadedBy(User $user): bool
    {
        return $user->canManageContent() || ($this->downloads_enabled && (! $this->download_roles || $user->hasPortalRole($this->download_roles)));
    }
}
