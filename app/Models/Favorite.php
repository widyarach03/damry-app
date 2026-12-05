<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Favorite extends Model
{
    protected $table = 'favorit';

    protected $primaryKey = 'id_favorit';

    protected $fillable = [
        'id_anggota',
        'id_buku',
        'user_id',
        'book_id',
    ];

    protected $appends = [
        'id',
        'user_id',
        'book_id',
    ];

    public function getIdAttribute()
    {
        return $this->attributes['id_favorit'] ?? null;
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
}