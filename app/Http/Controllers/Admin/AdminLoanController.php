<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLoanController extends Controller
{
    // MENAMPILKAN SELURUH PEMINJAMAN
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $loans = Loan::with(['user', 'book'])

            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    $q->whereHas('user', function ($user) use ($search) {
                        $user->where('nama', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })

                    ->orWhereHas('book', function ($book) use ($search) {
                        $book->where('judul_buku', 'like', '%' . $search . '%');
                    });

                });
            })

            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalLoans = Loan::count();

        $pendingLoans = Loan::where('status', 'pending')
            ->count();

        $approvedLoans = Loan::where('status', 'approved')
            ->count();

        $borrowedLoans = Loan::where('status', 'borrowed')
            ->count();

        $returnedLoans = Loan::where('status', 'returned')
            ->count();

        $rejectedLoans = Loan::where('status', 'rejected')
            ->count();

        $cancelledLoans = Loan::where('status', 'cancelled')
            ->count();

        $overdueLoans = Loan::where('status', 'borrowed')
            ->where('batas_pengembalian', '<', now())
            ->count();

        return view('admin.loans.index', compact(
            'loans',
            'search',
            'status',
            'totalLoans',
            'pendingLoans',
            'approvedLoans',
            'borrowedLoans',
            'returnedLoans',
            'rejectedLoans',
            'cancelledLoans',
            'overdueLoans'
        ));
    }


    // MELIHAT DETAIL PEMINJAMAN
    public function show(Loan $loan)
    {
        $loan->load(['user', 'book']);

        return view('admin.loans.show', compact('loan'));
    }


    // MENYETUJUI PENGAJUAN PEMINJAMAN
    public function approve(Loan $loan)
    {
        return DB::transaction(function () use ($loan) {

            $book = Book::whereKey($loan->id_buku)
                ->lockForUpdate()
                ->firstOrFail();

            $currentLoan = Loan::whereKey($loan->id_peminjaman)
                ->lockForUpdate()
                ->firstOrFail();

            if ($currentLoan->status !== 'pending') {
                return back()->with(
                    'error',
                    'Pengajuan ini sudah diproses.'
                );
            }

            if ($book->stok <= 0) {
                return back()->with(
                    'error',
                    'Peminjaman tidak dapat disetujui karena stok buku habis.'
                );
            }

            // Mengurangi stok buku
            $book->decrement('stok');

            // Memperbarui status peminjaman
            $currentLoan->update([
                'status' => 'approved',
                'id_admin' => auth('admin')->id(),
                'tanggal_persetujuan' => now(),
            ]);

            // Mencatat aktivitas admin
            $this->recordLoanActivity(
                $currentLoan,
                'Setujui Peminjaman',
                'Menyetujui pengajuan peminjaman. Stok buku berkurang 1 eksemplar.'
            );

            return back()->with(
                'success',
                'Pengajuan peminjaman berhasil disetujui.'
            );

        });
    }


    // MENOLAK PENGAJUAN PEMINJAMAN
    public function reject(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'notes' => 'required|string|max:1000',
        ], [
            'notes.required' => 'Alasan penolakan wajib diisi.',
            'notes.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        return DB::transaction(function () use ($loan, $validated) {

            $currentLoan = Loan::whereKey($loan->id_peminjaman)
                ->lockForUpdate()
                ->firstOrFail();

            if ($currentLoan->status !== 'pending') {
                return back()->with(
                    'error',
                    'Pengajuan ini sudah diproses.'
                );
            }

            $currentLoan->update([
                'status' => 'rejected',
                'id_admin' => auth('admin')->id(),
                'catatan' => $validated['notes'],
            ]);

            // Mencatat aktivitas admin
            $this->recordLoanActivity(
                $currentLoan,
                'Tolak Peminjaman',
                'Menolak pengajuan peminjaman. Alasan: ' .
                $validated['notes']
            );

            return back()->with(
                'success',
                'Pengajuan peminjaman berhasil ditolak.'
            );

        });
    }


    // KONFIRMASI PENGAMBILAN BUKU
    public function pickup(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'duration' => 'required|integer|min:1|max:30',
        ], [
            'duration.required' => 'Durasi peminjaman wajib diisi.',
            'duration.integer' => 'Durasi harus berupa angka.',
            'duration.min' => 'Durasi peminjaman minimal 1 hari.',
            'duration.max' => 'Durasi peminjaman maksimal 30 hari.',
        ]);

        return DB::transaction(function () use ($loan, $validated) {

            $currentLoan = Loan::whereKey($loan->id_peminjaman)
                ->lockForUpdate()
                ->firstOrFail();

            if ($currentLoan->status !== 'approved') {
                return back()->with(
                    'error',
                    'Peminjaman belum disetujui atau sudah diproses.'
                );
            }

            $borrowedAt = now();

            $currentLoan->update([
                'status' => 'borrowed',
                'id_admin' => auth('admin')->id(),
                'tanggal_pinjam' => $borrowedAt,
                'batas_pengembalian' => $borrowedAt->copy()
                    ->addDays((int) $validated['duration']),
            ]);

            // Mencatat aktivitas admin
            $this->recordLoanActivity(
                $currentLoan,
                'Konfirmasi Pengambilan',
                'Mengonfirmasi pengambilan buku dengan durasi ' .
                $validated['duration'] . ' hari. Jatuh tempo: ' .
                $currentLoan->batas_pengembalian->format('d/m/Y H:i') . '.'
            );

            return back()->with(
                'success',
                'Pengambilan buku berhasil dikonfirmasi.'
            );

        });
    }


    // KONFIRMASI PENGEMBALIAN BUKU
    public function returnBook(Loan $loan)
    {
        return DB::transaction(function () use ($loan) {

            $book = Book::whereKey($loan->id_buku)
                ->lockForUpdate()
                ->firstOrFail();

            $currentLoan = Loan::whereKey($loan->id_peminjaman)
                ->lockForUpdate()
                ->firstOrFail();

            if ($currentLoan->status !== 'borrowed') {
                return back()->with(
                    'error',
                    'Buku belum dipinjam atau sudah dikembalikan.'
                );
            }

            // Menambahkan kembali stok buku
            $book->increment('stok');

            $currentLoan->update([
                'status' => 'returned',
                'id_admin' => auth('admin')->id(),
                'tanggal_kembali' => now(),
            ]);

            // Mencatat aktivitas admin
            $this->recordLoanActivity(
                $currentLoan,
                'Konfirmasi Pengembalian',
                'Mengonfirmasi pengembalian buku. Stok bertambah 1 eksemplar.'
            );

            return back()->with(
                'success',
                'Pengembalian buku berhasil dikonfirmasi.'
            );

        });
    }


    // MEMBATALKAN PERSETUJUAN PEMINJAMAN
    public function cancel(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'notes' => 'required|string|max:1000',
        ], [
            'notes.required' => 'Alasan pembatalan wajib diisi.',
            'notes.max' => 'Alasan pembatalan maksimal 1000 karakter.',
        ]);

        return DB::transaction(function () use ($loan, $validated) {

            $book = Book::whereKey($loan->id_buku)
                ->lockForUpdate()
                ->firstOrFail();

            $currentLoan = Loan::whereKey($loan->id_peminjaman)
                ->lockForUpdate()
                ->firstOrFail();

            if ($currentLoan->status !== 'approved') {
                return back()->with(
                    'error',
                    'Hanya peminjaman yang sudah disetujui dan belum diambil yang dapat dibatalkan.'
                );
            }

            // Mengembalikan stok yang sebelumnya dikurangi
            $book->increment('stok');

            $currentLoan->update([
                'status' => 'cancelled',
                'id_admin' => auth('admin')->id(),
                'catatan' => $validated['notes'],
            ]);

            // Mencatat aktivitas admin
            $this->recordLoanActivity(
                $currentLoan,
                'Batalkan Peminjaman',
                'Membatalkan persetujuan peminjaman. Stok dikembalikan 1 eksemplar. Alasan: ' .
                $validated['notes']
            );

            return back()->with(
                'success',
                'Persetujuan peminjaman berhasil dibatalkan.'
            );

        });
    }


    // MENYIMPAN RIWAYAT AKTIVITAS PEMINJAMAN
    private function recordLoanActivity(
        Loan $loan,
        string $action,
        string $description
    ): void {
        $loan->loadMissing(['user', 'book']);

        $userName = $loan->user?->name ?? 'Pengguna tidak tersedia';

        $bookTitle = $loan->book?->title ?? 'Buku tidak tersedia';

        AuditLog::record(
            $action,
            'Peminjaman',
            'Peminjaman #' . $loan->id_peminjaman .
            ' | Pengguna: ' . $userName .
            ' | Buku: "' . $bookTitle . '". ' .
            $description
        );
    }
}