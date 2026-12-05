<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'id_admin',
        'action',
        'module',
        'description',
    ];

    protected $appends = [
        'user_id',
        'admin_name',
    ];

    public function getUserIdAttribute()
    {
        return $this->id_admin;
    }

    public function getAdminNameAttribute(): string
    {
        return $this->admin?->name ?? 'Admin tidak tersedia';
    }

    // Relasi dengan admin
    public function admin()
    {
        return $this->belongsTo(
            Admin::class,
            'id_admin',
            'id_admin'
        );
    }

    // Mempertahankan relasi lama
    public function user()
    {
        return $this->belongsTo(
            Admin::class,
            'id_admin',
            'id_admin'
        );
    }

    // Mencatat aktivitas admin
    public static function record(
        string $action,
        string $module,
        string $description
    ): void {
        $admin = auth('admin')->user();

        if (!$admin || !$admin->isAdmin()) {
            return;
        }

        self::create([
            'id_admin' => $admin->id_admin,
            'action' => $action,
            'module' => $module,
            'description' => $description,
        ]);
    }
}