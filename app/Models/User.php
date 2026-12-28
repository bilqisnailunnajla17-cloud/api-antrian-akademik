<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

// role sengaja TIDAK masuk Fillable untuk mencegah mass assignment (OWASP API3)
#[Fillable(['name', 'email', 'password', 'nim'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PETUGAS = 'petugas';

    public const ROLE_MAHASISWA = 'mahasiswa';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Kemampuan token (abilities) sesuai peran dengan prinsip least privilege.
     *
     * @return list<string>
     */
    public function tokenAbilities(): array
    {
        return match ($this->role) {
            self::ROLE_ADMIN => ['*'],
            self::ROLE_PETUGAS => ['tickets:read', 'tickets:create', 'tickets:call'],
            default => ['tickets:read', 'tickets:create'],
        };
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    public function isPetugas(): bool
    {
        return $this->hasRole(self::ROLE_PETUGAS);
    }

    public function isMahasiswa(): bool
    {
        return $this->hasRole(self::ROLE_MAHASISWA);
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_PETUGAS => 'petugas.dashboard',
            default => 'mahasiswa.dashboard',
        };
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Admin Akademik',
            self::ROLE_PETUGAS => 'Petugas Loket',
            default => 'Mahasiswa',
        };
    }
}
