<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormResponse extends Model
{
    protected $fillable = ['community_form_id', 'user_id', 'answers'];

    protected function casts(): array
    {
        return ['answers' => 'array'];
    }

    public function form()
    {
        return $this->belongsTo(CommunityForm::class, 'community_form_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function attachments()
    {
        return $this->hasMany(FormAttachment::class);
    }
}
