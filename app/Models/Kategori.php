<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    public const CREATED_AT = 'crtdt';
    public const UPDATED_AT = 'upddt';

    protected $fillable = [
        'name',
        'color',
        'aktif',
        'crtby',
        'updby',
    ];

    protected function casts(): array
    {
        return [
            'crtdt' => 'datetime',
            'upddt' => 'datetime',
        ];
    }

    public function modules(): HasMany
    {
        return $this->hasMany(Module::class, 'kategori', 'name');
    }
}
