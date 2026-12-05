<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // Menampilkan peminjaman aktif
    public function index(Request $request)
    {
        $loans = Loan::with('book')
            ->where('id_anggota', $request->user('web')->id_anggota)
            ->whereIn('status', [
                'pending',
                'approved',
                'borrowed'
            ])
            ->latest()
            ->get();

        return view('pinjaman', compact('loans'));
    }

    // Mengajukan peminjaman buku
    public function store(Request $request, Book $book)
    {
        $userId = $request->user('web')->id_anggota;

        return DB::transaction(function () use ($userId, $book) {

            $book = Book::whereKey($book->id_buku)
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa peminjaman yang masih aktif
            $existingLoan = Loan::where('id_anggota', $userId)
                ->where('id_buku', $book->id_buku)
                ->whereIn('status', [
                    'pending',
                    'approved',
                    'borrowed'
                ])
                ->exists();

            if ($existingLoan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kamu sudah memiliki pengajuan atau pinjaman aktif untuk buku ini.',
                ], 409);
            }

            // Memeriksa ketersediaan buku
            if ($book->stok <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stok buku sedang tidak tersedia.',
                ], 409);
            }

            // Menyimpan pengajuan peminjaman
            $loan = Loan::create([
                'id_anggota' => $userId,
                'id_buku' => $book->id_buku,
                'status' => 'pending',
                'tanggal_pengajuan' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pengajuan peminjaman berhasil dikirim.',
                'status' => $loan->status,
                'loan_id' => $loan->id_peminjaman,
            ]);
        });
    }

    // Membatalkan pengajuan peminjaman
    public function cancel(Request $request, $id)
    {
        $updated = Loan::where('id_peminjaman', $id)
            ->where('id_anggota', $request->user('web')->id_anggota)
            ->where('status', 'pending')
            ->update([
                'status' => 'cancelled',
            ]);

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Pengajuan tidak ditemukan atau tidak dapat dibatalkan.',
            ], 409);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengajuan peminjaman berhasil dibatalkan.',
            'status' => 'cancelled',
        ]);
    }

    // Menampilkan riwayat peminjaman
    public function history(Request $request)
    {
        $loans = DB::table('peminjaman')
            ->leftJoin('buku', 'peminjaman.id_buku', '=', 'buku.id_buku')
            ->leftJoin('anggota', 'peminjaman.id_anggota', '=', 'anggota.id_anggota')
            ->select(
                'peminjaman.id_peminjaman as id_riwayat',
                'peminjaman.id_peminjaman',
                'peminjaman.id_anggota',
                'peminjaman.id_buku',
                'peminjaman.status',
                'peminjaman.tanggal_pengajuan',
                'peminjaman.tanggal_pinjam',
                'peminjaman.tanggal_kembali',
                'buku.judul_buku',
                'buku.pengarang',
                'buku.gambar',
                'buku.stok',
                'anggota.nama as nama_anggota'
            )
            ->where('peminjaman.id_anggota', $request->user('web')->id_anggota)
            ->whereIn('peminjaman.status', [
                'returned',
                'rejected',
                'cancelled'
            ])
            ->orderByDesc('peminjaman.id_peminjaman')
            ->get();

        return view('riwayat', compact('loans'));
    }
}