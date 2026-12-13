<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['quiz_id', 'question', 'options', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option', 'points', 'created_by'])]
class QuizQuestion extends Model
{
    protected $casts = [
        'options' => 'array',
    ];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Kembalikan daftar opsi pilihan ganda secara dinamis (key huruf a, b, c, ... => teks opsi).
     *
     * @return array<string, string>
     */
    public function resolvedOptions(): array
    {
        if (is_array($this->options) && count($this->options) > 0) {
            return $this->options;
        }

        return array_filter([
            'a' => $this->option_a,
            'b' => $this->option_b,
            'c' => $this->option_c,
            'd' => $this->option_d,
        ], fn ($val) => $val !== null && $val !== '');
    }
}
