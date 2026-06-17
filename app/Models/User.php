<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User model (Admin/Staff accounts).
 *
 * Auth: Laravel session-based (Auth::attempt), bukan Sanctum token.
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'full_name',
        'email',
        'password',
        'role',
        'is_active',
        'last_login',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'role'              => UserRole::class,   // cast ke PHP Enum
            'is_active'         => 'boolean',
            'last_login'        => 'datetime',
        ];
    }

    // ─── Relationships ────────────────────────────────────────────────────────

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    public function hasRole(UserRole $role): bool
    {
        return $this->role === $role;
    }

    public function isAdminOrManager(): bool
    {
        return $this->role?->isAdminOrManager() ?? false;
    }
}
