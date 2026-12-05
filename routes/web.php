<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\Admin\AdminBookController;
use App\Http\Controllers\Admin\AdminLoanController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminAuditLogController;
use App\Models\User;
use App\Models\Book;
use App\Models\Favorite;
use App\Models\Loan;

/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

// HALAMAN UTAMA
Route::get('/', function () {
    return redirect('/direct-action-movement');
});

// HALAMAN LOADING
Route::get('/direct-action-movement', function () {
    return view('loading');
});

// BERANDA PENGUNJUNG
Route::get('/beranda', function () {
    return view('beranda');
})->name('beranda');

// HALAMAN TENTANG KAMI
Route::get('/tentang-kami', function () {
    return view('tentang-kami');
})->name('tentang-kami');

// HALAMAN KATALOG
Route::get('/katalog', function () {

    if (auth('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    $books = Book::orderBy('id_buku')->get();

    $favoriteIds = [];
    $activeLoanIds = [];

    if (auth('web')->check()) {

        $favoriteIds = Favorite::where('id_anggota', auth('web')->id())
            ->pluck('id_buku')
            ->toArray();

        $activeLoanIds = Loan::where('id_anggota', auth('web')->id())
            ->whereIn('status', [
                'pending',
                'approved',
                'borrowed'
            ])
            ->pluck('id_buku')
            ->toArray();
    }

    return view('katalog', compact(
        'books',
        'favoriteIds',
        'activeLoanIds'
    ));

})->name('katalog');


/*
|--------------------------------------------------------------------------
| LOGIN, REGISTER DAN RESET PASSWORD
|--------------------------------------------------------------------------
*/

// HALAMAN LOGIN
Route::get('/login', function () {

    if (auth('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (auth('web')->check()) {
        return redirect()->route('berandas');
    }

    return view('login');

})->name('login');

// CAPTCHA LOGIN
Route::get('/captcha', [AuthController::class, 'captcha'])
    ->middleware(['guest:web,admin', 'throttle:30,1'])
    ->name('captcha');

// PROSES LOGIN
Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['guest:web,admin', 'throttle:10,1'])
    ->name('login.process');

// HALAMAN REGISTER
Route::get('/register', function () {

    if (auth('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    if (auth('web')->check()) {
        return redirect()->route('berandas');
    }

    return view('register');

})->name('register');

// PROSES REGISTER
Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['guest:web,admin', 'throttle:5,1'])
    ->name('register.store');

// HALAMAN RESET PASSWORD
Route::get('/reset-password', function () {
    return view('reset-password');
})->middleware('guest:web,admin')->name('password.request');

// PROSES PERMINTAAN RESET PASSWORD
Route::post('/reset-password', [PasswordResetController::class, 'send'])
    ->middleware(['guest:web,admin', 'throttle:5,1'])
    ->name('password.email');

// HALAMAN KONFIRMASI RESET PASSWORD
Route::get('/reset-password-success', function () {
    return view('reset-password-success');
})->middleware('guest:web,admin')->name('password.sent');

// HALAMAN MEMBUAT PASSWORD BARU
Route::get('/reset-password/{token}', [PasswordResetController::class, 'show'])
    ->middleware('guest:web,admin')
    ->name('password.reset');

// PROSES UPDATE PASSWORD
Route::post('/reset-password/update', [PasswordResetController::class, 'update'])
    ->middleware(['guest:web,admin', 'throttle:5,1'])
    ->name('password.update');


/*
|--------------------------------------------------------------------------
| HALAMAN KHUSUS USER
|--------------------------------------------------------------------------
*/

Route::middleware(['user'])->group(function () {

    // BERANDA USER
    Route::get('/berandas', function () {

        $userId = auth('web')->id();

        $books = Book::orderBy('id_buku')->get();

        $favoriteIds = Favorite::where('id_anggota', $userId)
            ->pluck('id_buku')
            ->toArray();

        $activeLoanIds = Loan::where('id_anggota', $userId)
            ->whereIn('status', [
                'pending',
                'approved',
                'borrowed'
            ])
            ->pluck('id_buku')
            ->toArray();

        return view('berandas', compact(
            'books',
            'favoriteIds',
            'activeLoanIds'
        ));

    })->name('berandas');


    // HALAMAN PINJAMAN
    Route::get('/pinjaman', [LoanController::class, 'index'])
        ->name('pinjaman');


    // HALAMAN RIWAYAT
    Route::get('/riwayat', [LoanController::class, 'history'])
        ->name('riwayat');


    // DAFTAR BUKU FAVORIT
    Route::get('/favorites', [FavoriteController::class, 'index'])
        ->name('favorites.index');


    // PROSES SUKAI DAN BATAL SUKAI
    Route::post('/favorites/{book}/toggle', [FavoriteController::class, 'toggle'])
        ->name('favorites.toggle');


    // PROSES PENGAJUAN PEMINJAMAN
    Route::post('/loans/{book}', [LoanController::class, 'store'])
        ->name('loans.store');


    // PROSES PEMBATALAN PENGAJUAN
    Route::patch('/loans/{id}/cancel', [LoanController::class, 'cancel'])
        ->name('loans.cancel');


    // HALAMAN PROFIL USER
    Route::get('/profil', function () {

        $userId = auth('web')->id();

        $favoriteCount = Favorite::where('id_anggota', $userId)
            ->count();

        $borrowedCount = Loan::where('id_anggota', $userId)
            ->where('status', 'borrowed')
            ->count();

        $returnedCount = Loan::where('id_anggota', $userId)
            ->where('status', 'returned')
            ->count();

        return view('profil', compact(
            'favoriteCount',
            'borrowedCount',
            'returnedCount'
        ));

    })->name('profil');


    // HALAMAN EDIT PROFIL USER
    Route::get('/edit-profil', function () {

        $userId = auth('web')->id();

        $favoriteCount = Favorite::where('id_anggota', $userId)
            ->count();

        $borrowedCount = Loan::where('id_anggota', $userId)
            ->where('status', 'borrowed')
            ->count();

        $returnedCount = Loan::where('id_anggota', $userId)
            ->where('status', 'returned')
            ->count();

        return view('edit-profil', compact(
            'favoriteCount',
            'borrowedCount',
            'returnedCount'
        ));

    })->name('profil.edit');


    // PROSES UPDATE PROFIL
    Route::put('/profil/update', [ProfileController::class, 'update'])
        ->name('profil.update');

});


/*
|--------------------------------------------------------------------------
| HALAMAN KHUSUS ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['admin'])
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', function () {

            $totalUsers = User::count();

            $totalBooks = Book::count();

            $availableStock = Book::sum('stok');

            $pendingLoans = Loan::where('status', 'pending')
                ->count();

            $approvedLoans = Loan::where('status', 'approved')
                ->count();

            $activeLoans = Loan::where('status', 'borrowed')
                ->count();

            $returnedLoans = Loan::where('status', 'returned')
                ->count();

            $recentLoans = Loan::with(['user', 'book'])
                ->latest()
                ->take(5)
                ->get();

            return view('admin.dashboard', compact(
                'totalUsers',
                'totalBooks',
                'availableStock',
                'pendingLoans',
                'approvedLoans',
                'activeLoans',
                'returnedLoans',
                'recentLoans'
            ));

        })->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | KELOLA BUKU ADMIN
        |--------------------------------------------------------------------------
        */

        Route::resource('books', AdminBookController::class);


        /*
        |--------------------------------------------------------------------------
        | KELOLA PEMINJAMAN ADMIN
        |--------------------------------------------------------------------------
        */

        // DAFTAR SELURUH PEMINJAMAN
        Route::get('/loans', [AdminLoanController::class, 'index'])
            ->name('loans.index');


        // DETAIL PEMINJAMAN
        Route::get('/loans/{loan}', [AdminLoanController::class, 'show'])
            ->name('loans.show');


        // MENYETUJUI PEMINJAMAN
        Route::patch('/loans/{loan}/approve', [AdminLoanController::class, 'approve'])
            ->name('loans.approve');


        // MENOLAK PEMINJAMAN
        Route::patch('/loans/{loan}/reject', [AdminLoanController::class, 'reject'])
            ->name('loans.reject');


        // KONFIRMASI PENGAMBILAN BUKU
        Route::patch('/loans/{loan}/pickup', [AdminLoanController::class, 'pickup'])
            ->name('loans.pickup');


        // KONFIRMASI PENGEMBALIAN BUKU
        Route::patch('/loans/{loan}/return', [AdminLoanController::class, 'returnBook'])
            ->name('loans.return');


        // PEMBATALAN PERSETUJUAN PEMINJAMAN
        Route::patch('/loans/{loan}/cancel', [AdminLoanController::class, 'cancel'])
            ->name('loans.cancel');

        // KELOLA PENGGUNA ADMIN
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{user}', [AdminUserController::class, 'show'])
            ->name('users.show');

        // AUDIT LOG ADMIN
        Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])
            ->name('audit-logs.index');


    });


/*
|--------------------------------------------------------------------------
| LOGOUT ADMIN DAN USER
|--------------------------------------------------------------------------
*/
        Route::post('/logout', [AuthController::class, 'logout'])
            ->middleware('auth:web,admin')
            ->name('logout');