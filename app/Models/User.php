<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role_id',
        'is_active',
        'last_login_at',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permissions')
            ->withPivot('allowed');
    }

    public function getAllPermissions(): Collection
    {
        $rolePermissions = $this->role
            ? $this->role->permissions
            : collect();

        $userPermissions = $this->permissions()
            ->wherePivot('allowed', true)
            ->get();

        return $rolePermissions
            ->merge($userPermissions)
            ->unique('id')
            ->values();
    }

    public function hasPermission(string $permission): bool
    {
        if ($this->role && $this->role->slug === 'administrator') {
            return true;
        }

        return $this->getAllPermissions()
            ->contains('slug', $permission);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }
}
