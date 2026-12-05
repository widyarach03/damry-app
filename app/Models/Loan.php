<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Loan extends Model
{
    protected $table = 'peminjaman';

    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_admin',
        'id_anggota',
        'id_buku',
        'status',
        'tanggal_pengajuan',
        'tanggal_persetujuan',
        'tanggal_pinjam',
        'batas_pengembalian',
        'tanggal_kembali',
        'catatan',
        'denda',
        'jenis_denda',
        'user_id',
        'book_id',
        'requested_at',
        'approved_at',
        'borrowed_at',
        'due_at',
        'returned_at',
        'notes',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'datetime',
        'tanggal_persetujuan' => 'datetime',
        'tanggal_pinjam' => 'datetime',
        'batas_pengembalian' => 'datetime',
        'tanggal_kembali' => 'datetime',
        'denda' => 'decimal:2',
    ];

    protected $appends = [
        'id',
        'user_id',
        'book_id',
        'requested_at',
        'approved_at',
        'borrowed_at',
        'due_at',
        'returned_at',
        'notes',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['id_peminjaman'] ?? null;
    }

    protected function userId(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->id_anggota,
            set: fn ($value) => ['id_anggota' => $value],
        );
    }

    protected function bookId(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->id_buku,
            set: fn ($value) => ['id_buku' => $value],
        );
    }

    protected function requestedAt(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->tanggal_pengajuan,
            set: fn ($value) => [
                'tanggal_pengajuan' => $value === null
                    ? null
                    : $this->fromDateTime($value)
            ],
        );
    }

    protected function approvedAt(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->tanggal_persetujuan,
            set: fn ($value) => [
                'tanggal_persetujuan' => $value === null
                    ? null
                    : $this->fromDateTime($value)
            ],
        );
    }

    protected function borrowedAt(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->tanggal_pinjam,
            set: fn ($value) => [
                'tanggal_pinjam' => $value === null
                    ? null
                    : $this->fromDateTime($value)
            ],
        );
    }

    protected function dueAt(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->batas_pengembalian,
            set: fn ($value) => [
                'batas_pengembalian' => $value === null
                    ? null
                    : $this->fromDateTime($value)
            ],
        );
    }

    protected function returnedAt(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->tanggal_kembali,
            set: fn ($value) => [
                'tanggal_kembali' => $value === null
                    ? null
                    : $this->fromDateTime($value)
            ],
        );
    }

    protected function notes(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->catatan,
            set: fn ($value) => ['catatan' => $value],
        );
    }

    // Relasi dengan anggota
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_anggota',
            'id_anggota'
        );
    }

    // Relasi dengan buku
    public function book()
    {
        return $this->belongsTo(
            Book::class,
            'id_buku',
            'id_buku'
        );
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
}