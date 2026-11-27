<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormAttachment extends Model
{
    use SoftDeletes;

    protected $fillable = ['community_form_id', 'form_response_id', 'user_id', 'field_key', 'original_name', 'path', 'mime_type', 'size'];

    public function form()
    {
        return $this->belongsTo(CommunityForm::class, 'community_form_id');
    }

    public function response()
    {
        return $this->belongsTo(FormResponse::class, 'form_response_id');
    }

    public function canBeViewedBy(User $user): bool
    {
        if (! $this->form || ! $this->form->canBeViewedBy($user)) {
            return false;
        }
        return ! $this->form_response_id || $user->canManageContent() || $this->response?->user_id === $user->id;
    }
}
