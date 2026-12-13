<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['schedule_id', 'user_id', 'title', 'type', 'file_path', 'url', 'description', 'status'])]
class Material extends Model
{
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function author(): BelongsTo //nyimpan materi dengan status pending atau approved.
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

