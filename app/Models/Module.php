<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends Model
{
    use HasUuids;

    protected $table = 'modules';
    protected $keyType = 'string';
    public $incrementing = false;

    public const CREATED_AT = 'crtdt';
    public const UPDATED_AT = 'upddt';

    protected $fillable = [
        'id',
        'module',
        'descr',
        'kategori',
        'durasi',
        'icon',
        'aktif',
        'crtby',
        'updby',
    ];

    protected function casts(): array
    {
        return [
            'durasi' => 'integer',
            'crtdt' => 'datetime',
            'upddt' => 'datetime',
        ];
    }

    public function kategoriRef(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori', 'name');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'id_module')->orderBy('seqno');
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'module_id');
    }
}
