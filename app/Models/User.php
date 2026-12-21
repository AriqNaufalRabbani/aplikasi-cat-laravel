<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    public const CREATED_AT = 'crtdt';
    public const UPDATED_AT = 'upddt';

    protected $fillable = [
        'username',
        'fullname',
        'email',
        'password',
        'role',
        'aktif',
        'crtby',
        'updby',
        'session_token',
    ];

    protected $hidden = [
        'password',
        'session_token',
    ];

    protected function casts(): array
    {
        return [
            'crtdt' => 'datetime',
            'upddt' => 'datetime',
        ];
    }

    public function getRememberTokenName(): ?string
    {
        return null;
    }

    public function isAdmin(): bool
    {
        return in_array(strtolower((string) $this->role), ['admin', 'it'], true);
    }

    public function isPeserta(): bool
    {
        return strtolower((string) $this->role) === 'peserta';
    }

    public function isActive(): bool
    {
        return strtoupper((string) $this->aktif) === 'Y';
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'user_id');
    }
}
