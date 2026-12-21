<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasUuids;

    protected $table = 'questions';
    protected $keyType = 'string';
    public $incrementing = false;

    public const CREATED_AT = 'crtdt';
    public const UPDATED_AT = 'upddt';

    protected $fillable = [
        'id',
        'id_module',
        'question',
        'seqno',
        'image',
        'key_answer',
        'aktif',
        'crtby',
        'updby',
    ];

    protected function casts(): array
    {
        return [
            'seqno' => 'integer',
            'crtdt' => 'datetime',
            'upddt' => 'datetime',
        ];
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'id_module');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class, 'id_question')->orderBy('seqno');
    }
}
