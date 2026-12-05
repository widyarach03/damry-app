<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Loan;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    // MENAMPILKAN DAFTAR ANGGOTA
    public function index(Request $request)
    {
        $search = $request->input('search');

        $users = User::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('telepon', 'like', '%' . $search . '%');
                });
            })
            ->withCount([
                'loans',
                'loans as active_loans_count' => function ($query) {
                    $query->whereIn('status', [
                        'pending',
                        'approved',
                        'borrowed'
                    ]);
                }
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // TOTAL ANGGOTA
        $totalUsers = User::count();

        // ANGGOTA DENGAN PEMINJAMAN AKTIF
        $activeUsers = User::whereHas('loans', function ($query) {
                $query->whereIn('status', [
                    'pending',
                    'approved',
                    'borrowed'
                ]);
            })
            ->count();

        // ANGGOTA BARU BULAN INI
        $newUsers = User::where(
                'created_at',
                '>=',
                now()->startOfMonth()
            )
            ->count();

        return view('admin.users.index', compact(
            'users',
            'search',
            'totalUsers',
            'activeUsers',
            'newUsers'
        ));
    }

    // MENAMPILKAN DETAIL ANGGOTA
    public function show(User $user)
    {
        abort_unless($user->isUser(), 404);

        $loans = Loan::with('book')
            ->where('id_anggota', $user->id_anggota)
            ->latest()
            ->paginate(10);

        $totalLoans = Loan::where(
            'id_anggota',
            $user->id_anggota
        )->count();

        $activeLoans = Loan::where(
                'id_anggota',
                $user->id_anggota
            )
            ->whereIn('status', [
                'pending',
                'approved',
                'borrowed'
            ])
            ->count();

        $returnedLoans = Loan::where(
                'id_anggota',
                $user->id_anggota
            )
            ->where('status', 'returned')
            ->count();

        $favoriteCount = $user->favorites()->count();

        return view('admin.users.show', compact(
            'user',
            'loans',
            'totalLoans',
            'activeLoans',
            'returnedLoans',
            'favoriteCount'
        ));
    }
}