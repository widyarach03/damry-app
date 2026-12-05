<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminBookController extends Controller
{
    // MENAMPILKAN DAFTAR BUKU
    public function index(Request $request)
    {
        $search = $request->input('search');

        $books = Book::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul_buku', 'like', '%' . $search . '%')
                        ->orWhere('pengarang', 'like', '%' . $search . '%')
                        ->orWhere('kategori', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalBooks = Book::count();
        $availableStock = Book::sum('stok');
        $outOfStock = Book::where('stok', 0)->count();

        return view('admin.books.index', compact(
            'books',
            'search',
            'totalBooks',
            'availableStock',
            'outOfStock'
        ));
    }

    // HALAMAN TAMBAH BUKU
    public function create()
    {
        return view('admin.books.create');
    }

    // PROSES MENAMBAHKAN BUKU
    public function store(Request $request)
    {
        $validated = $this->validateBook($request);

        $validated['image'] = null;
        $validated['id_admin'] = auth('admin')->id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request
                ->file('image')
                ->hashName();

            $request->file('image')->move(
                public_path('images'),
                $validated['image']
            );
        }

        try {
            DB::transaction(function () use ($validated) {
                $book = Book::create($validated);

                AuditLog::record(
                    'Tambah Buku',
                    'Buku',
                    'Menambahkan buku "' . $book->title .
                    '" dengan stok ' . $book->stock . ' eksemplar.'
                );
            });
        } catch (\Throwable $e) {
            $this->deleteUploadedCover($validated['image']);

            throw $e;
        }

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // MELIHAT DETAIL BUKU
    public function show(Book $book)
    {
        return view('admin.books.show', compact('book'));
    }

    // HALAMAN EDIT BUKU
    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    // PROSES UPDATE BUKU
    public function update(Request $request, Book $book)
    {
        $validated = $this->validateBook($request);

        unset($validated['image']);

        $newImage = null;
        $oldImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->hashName();

            $request->file('image')->move(
                public_path('images'),
                $newImage
            );

            $validated['image'] = $newImage;
        }

        try {
            DB::transaction(function () use (
                $book,
                $validated,
                &$oldImage
            ) {
                $currentBook = Book::whereKey($book->id_buku)
                    ->lockForUpdate()
                    ->firstOrFail();

                $oldImage = $currentBook->image;
                $oldStock = $currentBook->stock;
                $oldTitle = $currentBook->title;

                $currentBook->update($validated);

                if ($currentBook->wasChanged([
                    'judul_buku',
                    'pengarang',
                    'tahun_terbit',
                    'kategori',
                    'sinopsis',
                    'stok',
                    'gambar'
                ])) {
                    $description = 'Memperbarui data buku "' .
                        $oldTitle . '".';

                    if ($oldTitle !== $currentBook->title) {
                        $description .= ' Judul diubah menjadi "' .
                            $currentBook->title . '".';
                    }

                    if ((int) $oldStock !== (int) $currentBook->stock) {
                        $description .= ' Stok berubah dari ' .
                            $oldStock . ' menjadi ' .
                            $currentBook->stock . ' eksemplar.';
                    }

                    AuditLog::record(
                        'Edit Buku',
                        'Buku',
                        $description
                    );
                }
            });
        } catch (\Throwable $e) {
            $this->deleteUploadedCover($newImage);

            throw $e;
        }

        if ($newImage && $oldImage !== $newImage) {
            $this->deleteUploadedCover($oldImage);
        }

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    // PROSES MENGHAPUS BUKU
    public function destroy(Book $book)
    {
        $image = null;

        $deleted = DB::transaction(function () use (
            $book,
            &$image
        ) {
            $currentBook = Book::whereKey($book->id_buku)
                ->lockForUpdate()
                ->firstOrFail();

            $hasLoans = Loan::where(
                'id_buku',
                $currentBook->id_buku
            )->exists();

            if ($hasLoans) {
                return false;
            }

            $image = $currentBook->image;
            $title = $currentBook->title;

            $currentBook->delete();

            AuditLog::record(
                'Hapus Buku',
                'Buku',
                'Menghapus buku "' . $title . '" dari katalog.'
            );

            return true;
        });

        if (!$deleted) {
            return redirect()
                ->route('admin.books.index')
                ->with(
                    'error',
                    'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.'
                );
        }

        $this->deleteUploadedCover($image);

        return redirect()
            ->route('admin.books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    // VALIDASI DATA BUKU
    private function validateBook(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'nullable|integer|min:1|max:' . date('Y'),
            'category' => 'required|string|max:255',
            'synopsis' => 'nullable|string|max:10000',
            'stock' => 'required|integer|min:0|max:100000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'title.required' => 'Judul buku wajib diisi.',
            'author.required' => 'Nama penulis wajib diisi.',
            'year.integer' => 'Tahun terbit harus berupa angka.',
            'year.min' => 'Tahun terbit tidak valid.',
            'year.max' => 'Tahun terbit tidak boleh melebihi tahun sekarang.',
            'category.required' => 'Kategori buku wajib diisi.',
            'stock.required' => 'Jumlah stok wajib diisi.',
            'stock.integer' => 'Jumlah stok harus berupa angka.',
            'stock.min' => 'Jumlah stok tidak boleh negatif.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format cover harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran cover maksimal 2 MB.',
        ]);
    }

    // MENGHAPUS COVER HASIL UPLOAD ADMIN
    private function deleteUploadedCover(?string $image): void
    {
        if (!$image) {
            return;
        }

        if (!preg_match(
            '/^[a-zA-Z0-9]{40}\.(jpg|jpeg|png|webp)$/i',
            $image
        )) {
            return;
        }

        if (Book::where('gambar', $image)->exists()) {
            return;
        }

        $path = public_path('images/' . $image);

        if (is_file($path)) {
            unlink($path);
        }
    }
}