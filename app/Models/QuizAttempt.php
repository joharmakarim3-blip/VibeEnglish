<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    protected $fillable = [
        'user_id', 'score', 'total_questions', 'points_earned',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
