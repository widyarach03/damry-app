<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'username',
        'nama',
        'name',
        'email',
        'password',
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

    public function getIdAttribute()
    {
        return $this->attributes['id_admin'] ?? null;
    }

    public function getRoleAttribute(): string
    {
        return 'admin';
    }

    public function isAdmin(): bool
    {
        return true;
    }

    public function isUser(): bool
    {
        return false;
    }

    public function books()
    {
        return $this->hasMany(
            Book::class,
            'id_admin',
            'id_admin'
        );
    }

    public function loans()
    {
        return $this->hasMany(
            Loan::class,
            'id_admin',
            'id_admin'
        );
    }

    public function auditLogs()
    {
        return $this->hasMany(
            AuditLog::class,
            'id_admin',
            'id_admin'
        );
    }
}