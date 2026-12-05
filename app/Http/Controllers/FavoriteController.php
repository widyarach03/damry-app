<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    // Menampilkan daftar buku yang disukai
    public function index(Request $request)
    {
        $favorites = Favorite::with('book')
            ->where('id_anggota', $request->user('web')->id_anggota)
            ->latest()
            ->get();

        return response()->json([
            'favorites' => $favorites,
            'favorite_count' => $favorites->count(),
        ]);
    }

    // Menambah atau menghapus buku favorit
    public function toggle(Request $request, Book $book)
    {
        $userId = $request->user('web')->id_anggota;

        return DB::transaction(function () use ($userId, $book) {

            // Mencegah permintaan bersamaan
            Book::whereKey($book->id_buku)
                ->lockForUpdate()
                ->firstOrFail();

            $favorite = Favorite::where('id_anggota', $userId)
                ->where('id_buku', $book->id_buku)
                ->first();

            if ($favorite) {
                $favorite->delete();

                $liked = false;
                $message = 'Buku dihapus dari favorit.';
            } else {
                Favorite::create([
                    'id_anggota' => $userId,
                    'id_buku' => $book->id_buku,
                ]);

                $liked = true;
                $message = 'Buku ditambahkan ke favorit.';
            }

            $favoriteCount = Favorite::where('id_anggota', $userId)
                ->count();

            return response()->json([
                'success' => true,
                'liked' => $liked,
                'message' => $message,
                'favorite_count' => $favoriteCount,
            ]);
        });
    }
}