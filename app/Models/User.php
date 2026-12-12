<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_BUYER = 'pembeli';
    public const ROLE_SELLER = 'penjual';
    public const ROLE_ADMIN = 'admin';


    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'city',
        'bio',
        'avatar_path'
    ];


    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isBuyer(): bool
    {
        return $this->role === self::ROLE_BUYER;
    }

    /** Penjual atau admin boleh memasang & mengelola iklan. */
    public function isSeller(): bool
    {
        return in_array($this->role, [self::ROLE_SELLER, self::ROLE_ADMIN], true);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function listings(): HasMany
    {
        return $this->hasMany(Listing::class);
    }

    /** Data ringkas untuk frontend (window.JB_USER). */

    public function toClient(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'avatar' => $this->avatar_path
                ? asset('storage/' . $this->avatar_path)
                : null,
        ];
    }

}
