<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'anggota';

    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'nama',
        'name',
        'alamat',
        'telepon',
        'phone',
        'email',
        'password',
        'profile_photo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['nama'] ?? null,
            set: fn ($value) => ['nama' => $value],
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['telepon'] ?? null,
            set: fn ($value) => ['telepon' => $value],
        );
    }

    public function getIdAttribute()
    {
        return $this->attributes['id_anggota'] ?? null;
    }

    public function getRoleAttribute(): string
    {
        return 'user';
    }

    public function isAdmin(): bool
    {
        return false;
    }

    public function isUser(): bool
    {
        return true;
    }

    public function favorites()
    {
        return $this->hasMany(
            Favorite::class,
            'id_anggota',
            'id_anggota'
        );
    }

    public function loans()
    {
        return $this->hasMany(
            Loan::class,
            'id_anggota',
            'id_anggota'
        );
    }
}