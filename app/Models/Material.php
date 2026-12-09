<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'schedule_id', 'user_id', 'title', 'type', 'file_path', 'url', 'description', 'status',
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
