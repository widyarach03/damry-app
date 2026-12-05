<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman | DAMRY Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --dark: #24100f; --red: #ed071b; --muted: #746b6b; --line: #e8e1e1; }
        body { font-family: Poppins, sans-serif; background: #f6f4f4; color: var(--dark); }
        button, input, select { font: inherit; }
        .layout { display: grid; grid-template-columns: 245px minmax(0, 1fr); height: 100dvh; }
        .sidebar { background: var(--dark); color: white; padding: 26px 16px; display: flex; flex-direction: column; overflow-y: auto; }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 8px 28px; }
        .brand img { width: 48px; height: 48px; object-fit: contain; }
        .brand h2 { font-size: 26px; line-height: 1.1; }
        .brand h2 span { color: var(--red); }
        .brand small { font-size: 10px; color: #c9baba; }
        .nav-label { color: #c9baba; font-size: 10px; letter-spacing: 1.5px; margin: 15px 12px 9px; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 13px 12px; border-radius: 9px; color: white; text-decoration: none; font-size: 13px; margin-bottom: 5px; }
        .nav-item svg { width: 20px; height: 20px; flex-shrink: 0; }
        a.nav-item:hover { background: #50302e; }
        .nav-item.active, a.nav-item.active:hover { background: var(--red); font-weight: 600; }
        .nav-item.disabled { color: #b9a8a8; }
        .soon { margin-left: auto; font-size: 9px; }
        .sidebar-bottom { margin-top: auto; padding-top: 25px; }
        .logout { width: 100%; background: transparent; border: 1px solid #765454; color: white; padding: 11px; border-radius: 9px; cursor: pointer; }
        .logout:hover { background: #50302e; }
        .workspace { min-width: 0; overflow: auto; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 15px; background: white; padding: 17px 28px; border-bottom: 1px solid var(--line); }
        .topbar h1 { font-size: 19px; }
        .topbar small { color: var(--muted); font-size: 11px; }
        .account { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 39px; height: 39px; border-radius: 50%; background: #fce5e7; color: #b40013; display: grid; place-items: center; font-weight: 700; flex-shrink: 0; }
        .account strong { display: block; font-size: 12px; overflow-wrap: anywhere; }
        .content { padding: 24px 28px; max-width: 1600px; margin: auto; }
        .mobile-toggle { display: none; background: none; border: none; font-size: 25px; cursor: pointer; color: var(--dark); }
        .top-title { display: flex; align-items: center; gap: 12px; }
        .intro { background: var(--dark); color: white; border-radius: 14px; padding: 23px; margin-bottom: 20px; }
        .intro h2 { font-size: 21px; margin-bottom: 5px; }
        .intro p { font-size: 12px; color: #e1d5d5; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px; margin-bottom: 20px; }
        .stat { background: white; border: 1px solid var(--line); border-radius: 11px; padding: 14px; text-decoration: none; color: inherit; }
        .stat:hover { border-color: var(--red); }
        .stat span { font-size: 11px; color: var(--muted); display: block; }
        .stat strong { display: block; font-size: 25px; margin-top: 4px; }
        .stat.overdue strong { color: #b91c1c; }
        .panel { background: white; border: 1px solid var(--line); border-radius: 13px; padding: 20px; }
        .panel h2 { font-size: 17px; }
        .panel .subtitle { font-size: 12px; color: var(--muted); margin: 4px 0 16px; }
        .filters { display: flex; flex-wrap: wrap; align-items: end; gap: 10px; margin-bottom: 18px; }
        .field { display: grid; gap: 5px; font-size: 11px; font-weight: 500; }
        .field.search { flex: 1 1 230px; }
        input, select { border: 1px solid #ded6d6; border-radius: 8px; padding: 10px 12px; font-size: 12px; background: white; color: var(--dark); width: 100%; }
        .btn { display: inline-flex; align-items: center; justify-content: center; border: 1px solid transparent; border-radius: 8px; padding: 10px 14px; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; white-space: nowrap; }
        .primary { background: var(--red); color: white; }
        .primary:hover { background: #c90014; }
        .secondary { background: white; border-color: var(--line); color: var(--dark); }
        .table-wrap { overflow-x: auto; }
        table { border-collapse: collapse; width: 100%; min-width: 800px; text-align: left; font-size: 12px; }
        th { background: #f8f5f5; color: var(--muted); font-size: 11px; font-weight: 600; }
        th, td { padding: 13px 10px; border-bottom: 1px solid #eee8e8; vertical-align: middle; }
        td small { display: block; color: var(--muted); font-size: 10px; overflow-wrap: anywhere; }
        .book { display: flex; align-items: center; gap: 10px; min-width: 165px; }
        .book img { width: 39px; height: 54px; object-fit: cover; border-radius: 4px; background: #f5eeee; }
        .status { display: inline-block; border-radius: 20px; padding: 5px 9px; font-size: 10px; font-weight: 600; white-space: nowrap; }
        .pending { background: #fff1ce; color: #805000; }
        .approved { background: #e0edff; color: #194c94; }
        .borrowed { background: #e9e2ff; color: #5834a0; }
        .returned { background: #e1f5e8; color: #176238; }
        .rejected, .late { background: #ffe4e6; color: #a91d2d; }
        .cancelled { background: #efeded; color: #625858; }
        .late { display: block; width: fit-content; margin-top: 5px; }
        .empty { padding: 35px; text-align: center; color: var(--muted); }
        .pagination { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 17px; font-size: 11px; color: var(--muted); }
        .page-buttons { display: flex; align-items: center; gap: 8px; }
        .disabled-btn { opacity: .45; cursor: default; }
        .alert { padding: 12px 15px; border-radius: 8px; margin-bottom: 15px; font-size: 12px; }
        .success { background: #e1f5e8; color: #176238; }
        .error { background: #ffe4e6; color: #a91d2d; }
        @media (max-width: 768px) {
            .layout { display: block; height: auto; min-height: 100dvh; }
            .sidebar { display: none; }
            .sidebar.open { display: flex; }
            .mobile-toggle { display: block; }
            .workspace { overflow: visible; }
            .topbar { padding: 14px; }
            .content { padding: 16px; }
            .account strong { max-width: 100px; }
            .topbar h1 { font-size: 15px; }
            .panel { padding: 14px; }
        }
    </style>
</head>
<body>
@php
    $statuses = [
        'pending' => 'Menunggu persetujuan',
        'approved' => 'Disetujui',
        'borrowed' => 'Sedang dipinjam',
        'returned' => 'Dikembalikan',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ];
    $stats = [
        ['Total peminjaman', $totalLoans, ''],
        ['Menunggu', $pendingLoans, 'pending'],
        ['Disetujui', $approvedLoans, 'approved'],
        ['Dipinjam', $borrowedLoans, 'borrowed'],
        ['Dikembalikan', $returnedLoans, 'returned'],
        ['Ditolak', $rejectedLoans, 'rejected'],
        ['Dibatalkan', $cancelledLoans, 'cancelled'],
    ];
    $icons = [
        'dashboard' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'books' => 'M4 3h7v18H4z M14 3h6v18h-6z M4 7h7 M14 7h6',
        'clock' => 'M12 2a10 10 0 1 0 0 20a10 10 0 1 0 0-20 M12 6v6l4 2',
        'users' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 3a4 4 0 1 0 0 8a4 4 0 1 0 0-8 M17 4a4 4 0 0 1 0 8 M22 21v-2a4 4 0 0 0-4-4',
        'log' => 'M5 3h14v18H5z M8 8h8 M8 12h8 M8 16h5',
    ];
@endphp
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo DAMRY">
            <div><h2>DAM<span>RY</span></h2><small>ADMIN PANEL</small></div>
        </div>
        <nav aria-label="Menu Admin">
            <p class="nav-label">UTAMA</p>
            <a class="nav-item" href="{{ route('admin.dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['dashboard'] }}"/></svg>Dashboard</a>
            <p class="nav-label">PENGELOLAAN</p>
            <a class="nav-item" href="{{ route('admin.books.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['books'] }}"/></svg>Kelola Buku</a>
            <a class="nav-item active" href="{{ route('admin.loans.index') }}" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['clock'] }}"/></svg>Kelola Peminjaman</a>
            <a class="nav-item" href="{{ route('admin.users.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['users'] }}"/></svg>
                Kelola Pengguna
            </a>
            <a class="nav-item" href="{{ route('admin.audit-logs.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['log'] }}"/></svg>Audit Log</a>
        </nav>
        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirmAdminLogout(event)">
                @csrf
                <button class="logout" type="submit">Log Out</button>
            </form>
        </div>
    </aside>
    <main class="workspace">
        <header class="topbar">
            <div class="top-title">
                <button class="mobile-toggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" onclick="toggleSidebar(this)">&#9776;</button>
                <div><h1>Kelola Peminjaman</h1><small>Pengelolaan perpustakaan DAMRY</small></div>
            </div>
            <div class="account">
                <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                <div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div>
            </div>
        </header>
        <div class="content">
            <section class="intro"><h2>Kelola Peminjaman Buku</h2><p>Pantau pengajuan, pengambilan, dan pengembalian buku oleh anggota perpustakaan.</p></section>
            
            
            <section class="stats" aria-label="Statistik peminjaman">
                @foreach($stats as $stat)
                    <a class="stat" href="{{ route('admin.loans.index', array_filter(['status' => $stat[2]])) }}"><span>{{ $stat[0] }}</span><strong>{{ $stat[1] }}</strong></a>
                @endforeach
                <div class="stat overdue"><span>Terlambat</span><strong>{{ $overdueLoans }}</strong></div>
            </section>
            <section class="panel">
                <h2>Daftar Peminjaman</h2>
                <p class="subtitle">Pilih detail untuk melihat informasi dan memproses peminjaman.</p>
                <form class="filters" method="GET" action="{{ route('admin.loans.index') }}">
                    <label class="field search">Cari peminjaman<input type="search" name="search" value="{{ $search }}" placeholder="Nama, email, atau judul buku"></label>
                    <label class="field">Status<select name="status"><option value="">Semua status</option>@foreach($statuses as $key => $label)<option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>@endforeach</select></label>
                    <button class="btn primary" type="submit">Cari / Filter</button>
                    <a class="btn secondary" href="{{ route('admin.loans.index') }}">Reset</a>
                </form>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>ID</th><th>Peminjam</th><th>Buku</th><th>Pengajuan</th><th>Jatuh tempo</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                        @forelse($loans as $loan)
                            @php
                                $isLate = $loan->status === 'borrowed' && $loan->due_at && $loan->due_at->isPast();
                            @endphp
                            <tr>
                                <td>#{{ $loan->id }}</td>
                                <td><strong>{{ $loan->user->name ?? '—' }}</strong><small>{{ $loan->user->email ?? '—' }}</small></td>
                                <td><div class="book"><img src="{{ asset('images/' . ($loan->book->image ?? 'logo.png')) }}" alt="Cover buku" onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}';"><div><strong>{{ $loan->book->title ?? '—' }}</strong><small>{{ $loan->book->author ?? '—' }}</small></div></div></td>
                                <td>{{ $loan->requested_at?->format('d/m/Y') ?? '—' }}<small>{{ $loan->requested_at?->format('H:i') }}</small></td>
                                <td>{{ $loan->due_at?->format('d/m/Y') ?? '—' }}<small>{{ $loan->due_at?->format('H:i') }}</small></td>
                                <td><span class="status {{ $loan->status }}">{{ $statuses[$loan->status] ?? $loan->status }}</span>@if($isLate)<span class="status late">Terlambat</span>@endif</td>
                                <td><a class="btn primary" href="{{ route('admin.loans.show', $loan) }}">Lihat Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty">Tidak ada data peminjaman yang ditemukan.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <span>Menampilkan {{ $loans->firstItem() ?? 0 }}–{{ $loans->lastItem() ?? 0 }} dari {{ $loans->total() }} data</span>
                    <div class="page-buttons">
                        @if($loans->onFirstPage())<span class="btn secondary disabled-btn">Sebelumnya</span>@else<a class="btn secondary" href="{{ $loans->previousPageUrl() }}">Sebelumnya</a>@endif
                        <span>{{ $loans->currentPage() }} / {{ $loans->lastPage() }}</span>
                        @if($loans->hasMorePages())<a class="btn secondary" href="{{ $loans->nextPageUrl() }}">Selanjutnya</a>@else<span class="btn secondary disabled-btn">Selanjutnya</span>@endif
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>
<script>
    function toggleSidebar(button) {
        const opened = document.getElementById('sidebar').classList.toggle('open');
        button.setAttribute('aria-expanded', String(opened));
    }
</script>
@include('components.notification')
<script>
    function confirmAdminLogout(event) {
        event.preventDefault();
        const form = event.currentTarget;
        DAMRY.confirm({
            title: 'Konfirmasi Keluar',
            message: 'Keluar dari akun Admin?',
            confirmText: 'Ya, Keluar'
        }).then(confirmed => {
            if (confirmed) HTMLFormElement.prototype.submit.call(form);
        });
        return false;
    }

    (async function showFlashNotifications() {
        @if(session('success'))
            await DAMRY.notify({ type: 'success', title: 'Berhasil', message: {{ Illuminate\Support\Js::from(session('success')) }} });
        @endif
        @if(session('error'))
            await DAMRY.notify({ type: 'error', title: 'Terjadi Kesalahan', message: {{ Illuminate\Support\Js::from(session('error')) }} });
        @endif
    })();
</script>
</body>
</html>