<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna - DAMRY</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --dark: #24100f; --red: #ed071b; --muted: #746b6b; }
        body { font-family: Poppins, sans-serif; background: #f6f4f4; color: #24100f; }
        button, input { font: inherit; }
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
        .nav-item.active { background: var(--red); font-weight: 600; }
        .nav-item.disabled { color: #b9a8a8; cursor: default; }
        .soon { margin-left: auto; font-size: 9px; color: #d0bfbf; }
        .sidebar-bottom { margin-top: auto; padding-top: 25px; }
        .logout { width: 100%; background: transparent; border: 1px solid #765454; color: white; padding: 11px; border-radius: 9px; cursor: pointer; }
        .logout:hover { background: #50302e; }
        .workspace { min-width: 0; overflow: auto; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 15px; background: white; padding: 17px 28px; border-bottom: 1px solid #e8e1e1; }
        .topbar h1 { font-size: 19px; }
        .topbar small { color: var(--muted); font-size: 11px; }
        .account { display: flex; align-items: center; gap: 10px; }
        .avatar { width: 39px; height: 39px; border-radius: 50%; background: #fce5e7; color: #b40013; display: grid; place-items: center; font-weight: 700; }
        .account strong { display: block; font-size: 12px; }
        .content { padding: 24px 28px; max-width: 1600px; margin: auto; }
        .welcome { background: var(--dark); color: white; padding: 23px 26px; border-radius: 14px; display: flex; align-items: center; justify-content: space-between; gap: 15px; margin-bottom: 23px; border-left: 6px solid var(--red); }
        .welcome h2 { font-size: 24px; margin-bottom: 5px; }
        .welcome p { font-size: 12px; color: #e1d4d4; }
        .welcome svg { width: 58px; height: 58px; flex-shrink: 0; color: #ff858f; }
        .section-title { font-size: 16px; margin-bottom: 12px; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 13px; margin-bottom: 24px; }
        .stat { background: white; border: 1px solid #e9e2e2; border-radius: 12px; padding: 15px; min-width: 0; }
        .stat-icon { width: 35px; height: 35px; border-radius: 9px; display: grid; place-items: center; background: #fce8ea; color: #c4081b; margin-bottom: 9px; }
        .stat-icon svg { width: 20px; height: 20px; }
        .stat p { font-size: 11px; color: var(--muted); }
        .stat strong { font-size: 27px; line-height: 1.4; overflow-wrap: anywhere; }
        .panel { background: white; border: 1px solid #e9e2e2; border-radius: 12px; overflow: hidden; }
        .panel-head { padding: 17px 20px; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .panel-head h2 { font-size: 16px; }
        .panel-head p { color: var(--muted); font-size: 11px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 12px; }
        th { background: #f5f0f0; color: #675555; font-weight: 600; white-space: nowrap; }
        td, th { padding: 13px 18px; border-top: 1px solid #eee8e8; }
        .status { display: inline-block; border-radius: 20px; padding: 5px 10px; font-size: 10px; font-weight: 600; white-space: nowrap; background: #eee; color: #555; }
        .status-pending { background: #fff1d5; color: #875000; }
        .status-approved, .status-returned { background: #e2f4e8; color: #176238; }
        .status-borrowed { background: #e5edff; color: #254c98; }
        .status-rejected, .status-cancelled { background: #fce5e7; color: #a30d20; }
        .empty { text-align: center; padding: 35px; color: var(--muted); }
        .mobile-toggle { display: none; background: none; border: none; font-size: 25px; cursor: pointer; color: var(--dark); }
        .top-title { display: flex; align-items: center; gap: 12px; }
        @media (max-width: 1100px) { .stats { grid-template-columns: repeat(3,minmax(0,1fr)); } }
        @media (max-width: 768px) {
            .layout { display: block; height: auto; min-height: 100dvh; }
            .sidebar { display: none; }
            .sidebar.open { display: flex; }
            .mobile-toggle { display: block; }
            .workspace { overflow: visible; }
            .topbar { padding: 14px; }
            .content { padding: 16px; }
            .stats { grid-template-columns: repeat(2,minmax(0,1fr)); }
            .welcome { padding: 18px; }
            .welcome h2 { font-size: 19px; }
            .welcome svg { width: 35px; height: 35px; }
            .account strong { max-width: 100px; overflow-wrap: anywhere; }
            .topbar h1 { font-size: 15px; }
        }
        .stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .toolbar { flex-wrap: wrap; }
        .search { display: flex; flex-wrap: wrap; gap: 8px; padding: 0 20px 18px; }
        .search input { flex: 1; min-width: 160px; padding: 10px 12px; border: 1px solid #d8cccc; border-radius: 8px; font-size: 12px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 8px 12px; border: 1px solid #e3dada; border-radius: 7px; background: #f5f0f0; color: var(--dark); text-decoration: none; font-size: 12px; cursor: pointer; white-space: nowrap; }
        .btn.primary { background: var(--red); color: white; border-color: var(--red); }
        .btn.edit { background: #fff1d5; color: #875000; }
        .btn.danger { background: #fce5e7; color: #a30d20; }
        .btn.inactive { opacity: .5; cursor: default; }
        .actions { display: flex; gap: 6px; align-items: center; }
        .cover { width: 46px; height: 64px; object-fit: contain; border-radius: 4px; background: #f5f0f0; }
        .book-title { min-width: 160px; }
        .book-title small { display: block; color: var(--muted); margin-top: 4px; }
        .pagination { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; padding: 16px 20px; font-size: 11px; color: var(--muted); border-top: 1px solid #eee8e8; }
        .notice { padding: 12px 16px; border-radius: 8px; margin-bottom: 15px; font-size: 13px; }
        .notice.success { background: #e2f4e8; color: #176238; }
        .notice.error { background: #fce5e7; color: #a30d20; }
        @media (max-width: 768px) { .stats { grid-template-columns: repeat(2,minmax(0,1fr)); } .search { padding: 0 12px 14px; } }
        .nav-item:not(.disabled):not(.active):hover { background: #50302e; }
        .profile-panel { margin: 18px 0 24px; }
        .profile-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 20px; padding: 0 20px 22px; }
        .profile-grid small { display: block; color: var(--muted); font-size: 11px; margin-bottom: 5px; }
        .profile-grid strong { font-size: 14px; overflow-wrap: anywhere; }
        .stats { grid-template-columns: repeat(4,minmax(0,1fr)); }
        @media(max-width: 768px) { .stats { grid-template-columns: repeat(2,minmax(0,1fr)); } .profile-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
@php
    $icons = [
        'dashboard' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'books' => 'M4 3h7v18H4z M14 3h6v18h-6z M4 7h7 M14 7h6',
        'users' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 3a4 4 0 1 0 0 8a4 4 0 1 0 0-8 M17 4a4 4 0 0 1 0 8 M22 21v-2a4 4 0 0 0-4-4',
        'stock' => 'M3 7l9-4 9 4v10l-9 4-9-4z M3 7l9 4 9-4 M12 11v10',
        'clock' => 'M12 2a10 10 0 1 0 0 20a10 10 0 1 0 0-20 M12 6v6l4 2',
        'check' => 'M4 12l5 5L20 6',
        'return' => 'M9 5L3 11l6 6 M3 11h12a5 5 0 0 1 5 5v3',
        'log' => 'M5 3h14v18H5z M8 8h8 M8 12h8 M8 16h5',
    ];
    $stats = [
        ['Total pengajuan', $totalLoans, 'books'],
        ['Pinjaman aktif', $activeLoans, 'clock'],
        ['Buku dikembalikan', $returnedLoans, 'check'],
        ['Buku favorit', $favoriteCount, 'books'],
    ];
    $statuses = ['pending'=>'Menunggu persetujuan', 'approved'=>'Disetujui', 'borrowed'=>'Dipinjam', 'returned'=>'Dikembalikan', 'rejected'=>'Ditolak', 'cancelled'=>'Dibatalkan'];
@endphp
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo DAMRY">
            <div><h2>DAM<span>RY</span></h2><small>ADMIN PANEL</small></div>
        </div>
        <nav aria-label="Menu Admin">
            <p class="nav-label">UTAMA</p>
            <a class="nav-item" href="{{ route('admin.dashboard') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['dashboard'] }}"/></svg>
                Dashboard
            </a>
            <p class="nav-label">PENGELOLAAN</p>
            <a class="nav-item" href="{{ route('admin.books.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['books'] }}"/></svg>
                Kelola Buku
            </a>
            <a class="nav-item" href="{{ route('admin.loans.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['clock'] }}"/></svg>
                Kelola Peminjaman
            </a>
            <a class="nav-item active" href="{{ route('admin.users.index') }}" aria-current="page">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['users'] }}"/></svg>
                Kelola Pengguna
            </a>
            <a class="nav-item" href="{{ route('admin.audit-logs.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['log'] }}"/></svg>
                Audit Log
            </a>
        </nav>
        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirmLogout(event)">
                @csrf
                <button class="logout" type="submit">Log Out</button>
            </form>
        </div>
    </aside>
    <main class="workspace">
        <header class="topbar">
            <div class="top-title">
                <button class="mobile-toggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" onclick="toggleSidebar(this)">☰</button>
                <div><h1>Detail Pengguna</h1><small>Informasi anggota perpustakaan DAMRY</small></div>
            </div>
            <div class="account">
                <div class="avatar">A</div>
                <div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div>
            </div>
        </header>
        <div class="content">
            <a class="btn" href="{{ route('admin.users.index') }}">← Kembali ke daftar pengguna</a>
            <section class="panel profile-panel">
                <div class="panel-head"><h2>Informasi Pengguna</h2></div>
                <div class="profile-grid">
                    <div><small>Nama lengkap</small><strong>{{ $user->name }}</strong></div>
                    <div><small>Email</small><strong>{{ $user->email }}</strong></div>
                    <div><small>Nomor telepon</small><strong>{{ $user->phone ?: '—' }}</strong></div>
                    <div><small>Tanggal terdaftar</small><strong>{{ $user->created_at?->format('d/m/Y H:i') ?? '—' }}</strong></div>
                </div>
            </section>
            <h2 class="section-title">Ringkasan aktivitas</h2>
            <section class="stats" aria-label="Statistik pengguna">
                @foreach ($stats as [$label, $value, $icon])
                    <article class="stat">
                        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons[$icon] }}"/></svg></div>
                        <p>{{ $label }}</p>
                        <strong>{{ number_format($value, 0, ',', '.') }}</strong>
                    </article>
                @endforeach
            </section>
            <section class="panel">
                <div class="panel-head"><div><h2>Riwayat Peminjaman</h2><p>{{ $loans->total() }} pengajuan</p></div></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>No.</th><th>Judul Buku</th><th>Pengajuan</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse($loans as $loan)
                                <tr>
                                    <td>{{ $loans->firstItem() + $loop->index }}</td>
                                    <td><strong>{{ $loan->book?->title ?? 'Buku tidak tersedia' }}</strong></td>
                                    <td>{{ $loan->requested_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                    <td>{{ $loan->due_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                    <td><span class="status status-{{ $loan->status }}">{{ $statuses[$loan->status] ?? $loan->status }}</span></td>
                                    <td><a class="btn primary" href="{{ route('admin.loans.show', $loan) }}">Lihat Detail</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="empty">Pengguna belum memiliki riwayat peminjaman.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <span>Menampilkan {{ $loans->firstItem() ?? 0 }}–{{ $loans->lastItem() ?? 0 }} dari {{ $loans->total() }} pengajuan</span>
                    <div class="actions">
                        @if($loans->onFirstPage())
                            <span class="btn inactive">Sebelumnya</span>
                        @else
                            <a class="btn" href="{{ $loans->previousPageUrl() }}">Sebelumnya</a>
                        @endif
                        <span>{{ $loans->currentPage() }} / {{ $loans->lastPage() }}</span>
                        @if($loans->hasMorePages())
                            <a class="btn" href="{{ $loans->nextPageUrl() }}">Berikutnya</a>
                        @else
                            <span class="btn inactive">Berikutnya</span>
                        @endif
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
    function confirmLogout(event) {
        event.preventDefault();
        const form = event.currentTarget;
        DAMRY.confirm({title: 'Konfirmasi Logout', message: 'Keluar dari akun Admin?', confirmText: 'Ya, Keluar'}).then(confirmed => {
            if (confirmed) HTMLFormElement.prototype.submit.call(form);
        });
        return false;
    }
    (async function () {
        @if(session('success'))
            await DAMRY.notify({type: 'success', message: {{ Illuminate\Support\Js::from(session('success')) }}});
        @endif
        @if(session('error'))
            await DAMRY.notify({type: 'error', message: {{ Illuminate\Support\Js::from(session('error')) }}});
        @endif
    })();
</script>
</body>
</html>