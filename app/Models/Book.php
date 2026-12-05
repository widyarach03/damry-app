<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Book extends Model
{
    protected $table = 'buku';

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'judul_buku',
        'pengarang',
        'gambar',
        'tahun_terbit',
        'kategori',
        'sinopsis',
        'stok',
        'id_admin',
        'title',
        'author',
        'image',
        'year',
        'category',
        'synopsis',
        'stock',
    ];

    protected $casts = [
        'stok' => 'integer',
    ];

    protected $appends = [
        'id',
        'title',
        'author',
        'image',
        'year',
        'category',
        'synopsis',
        'stock',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['id_buku'] ?? null;
    }

    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['judul_buku'] ?? null,
            set: fn ($value) => ['judul_buku' => $value],
        );
    }

    protected function author(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['pengarang'] ?? null,
            set: fn ($value) => ['pengarang' => $value],
        );
    }

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['gambar'] ?? null,
            set: fn ($value) => ['gambar' => $value],
        );
    }

    protected function year(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['tahun_terbit'] ?? null,
            set: fn ($value) => ['tahun_terbit' => $value],
        );
    }

    protected function category(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['kategori'] ?? null,
            set: fn ($value) => ['kategori' => $value],
        );
    }

    protected function synopsis(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->attributes['sinopsis'] ?? null,
            set: fn ($value) => ['sinopsis' => $value],
        );
    }

    protected function stock(): Attribute
    {
        return Attribute::make(
            get: fn () => (int) ($this->attributes['stok'] ?? 0),
            set: fn ($value) => ['stok' => $value],
        );
    }

    public function admin()
    {
        return $this->belongsTo(
            Admin::class,
            'id_admin',
            'id_admin'
        );
    }

    public function loans()
    {
        return $this->hasMany(
            Loan::class,
            'id_buku',
            'id_buku'
        );
    }

    public function favorites()
    {
        return $this->hasMany(
            Favorite::class,
            'id_buku',
            'id_buku'
        );
    }
}