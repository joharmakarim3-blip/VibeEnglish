<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'schedule_id', 'title', 'instructions', 'deadline', 'max_points',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}
