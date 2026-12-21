<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    use HasUuids;

    protected $table = 'exam_attempts';
    protected $keyType = 'string';
    public $incrementing = false;

    public const CREATED_AT = 'crtdt';
    public const UPDATED_AT = null;

    public const PASSING_SCORE = 70;

    protected $fillable = [
        'id',
        'user_id',
        'module_id',
        'total_question',
        'correct_count',
        'wrong_count',
        'score',
        'crtdt',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'total_question' => 'integer',
            'correct_count' => 'integer',
            'wrong_count' => 'integer',
            'score' => 'integer',
            'crtdt' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function examAnswers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class, 'attempt_id');
    }

    public function isFinished(): bool
    {
        return $this->finished_at !== null;
    }

    public function isPassed(): bool
    {
        return $this->isFinished() && ($this->score ?? 0) >= self::PASSING_SCORE;
    }
}
