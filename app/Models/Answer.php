<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    use HasUuids;

    protected $table = 'answers';
    protected $keyType = 'string';
    public $incrementing = false;

    public const CREATED_AT = 'crtdt';
    public const UPDATED_AT = 'upddt';

    protected $fillable = [
        'id',
        'id_question',
        'answer',
        'seqno',
        'image',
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

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'id_question');
    }
}
