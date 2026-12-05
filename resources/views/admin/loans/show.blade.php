<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Peminjaman | DAMRY Admin</title>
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
        .detail-grid { display:grid; grid-template-columns: 160px minmax(0,1fr); gap:24px; margin:20px 0; }
        .cover { width:100%; aspect-ratio: 2/3; object-fit:contain; background:#f6f4f4; border-radius:8px; }
        .details { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:16px; }
        .details dt { color:var(--muted); font-size:12px; }
        .details dd { font-size:14px; overflow-wrap:anywhere; }
        .actions { display:grid; gap:16px; margin-top:18px; }
        .actions form { border:1px solid var(--line); border-radius:10px; padding:16px; display:grid; gap:10px; }
        textarea { font:inherit; width:100%; border:1px solid var(--line); border-radius:8px; padding:10px; resize:vertical; }
        .notes { white-space:pre-wrap; overflow-wrap:anywhere; font-size:13px; }
        @media(max-width:600px) { .detail-grid { grid-template-columns:1fr; } .cover { max-width:150px; } }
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
            <form method="POST" action="{{ route('logout') }}" onsubmit="return confirmAdminAction(event, 'Konfirmasi Keluar', 'Keluar dari akun Admin?', 'Ya, Keluar')">
                @csrf
                <button class="logout" type="submit">Log Out</button>
            </form>
        </div>
    </aside>
    <main class="workspace">
        <header class="topbar">
            <div class="top-title">
                <button class="mobile-toggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" onclick="toggleSidebar(this)">&#9776;</button>
                <div><h1>Detail Peminjaman</h1><small>Pengelolaan perpustakaan DAMRY</small></div>
            </div>
            <div class="account">
                <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                <div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div>
            </div>
        </header>
        <div class="content">
            <a class="btn secondary" href="{{ route('admin.loans.index') }}">← Kembali ke daftar</a>
            <br><br>
            @if(session('success'))<div class="alert success" role="status">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert error" role="alert">{{ session('error') }}</div>@endif
            @if($errors->any())
                <div class="alert error" role="alert">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif
            <section class="panel">
                <h2>Detail Peminjaman #{{ $loan->id }}</h2>
                <p class="subtitle">Informasi peminjam dan buku yang diajukan.</p>
                <span class="status {{ $loan->status }}">{{ $statuses[$loan->status] ?? $loan->status }}</span>
                @if($loan->status === 'borrowed' && $loan->due_at && $loan->due_at->isPast())
                    <span class="status late">Terlambat</span>
                @endif
                <div class="detail-grid">
                    <img class="cover" src="{{ asset('images/' . ($loan->book->image ?: 'logo.png')) }}" alt="Cover buku" onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}'">
                    <dl class="details">
                        <div><dt>Judul buku</dt><dd>{{ $loan->book->title }}</dd></div>
                        <div><dt>Penulis</dt><dd>{{ $loan->book->author }}</dd></div>
                        <div><dt>Stok tersedia</dt><dd>{{ $loan->book->stock }} eksemplar</dd></div>
                        <div><dt>Nama peminjam</dt><dd>{{ $loan->user->name }}</dd></div>
                        <div><dt>Email</dt><dd>{{ $loan->user->email }}</dd></div>
                        <div><dt>Nomor telepon</dt><dd>{{ $loan->user->phone ?? '—' }}</dd></div>
                        @foreach(['requested_at'=>'Tanggal pengajuan','approved_at'=>'Tanggal persetujuan','borrowed_at'=>'Tanggal pengambilan','due_at'=>'Jatuh tempo','returned_at'=>'Tanggal pengembalian'] as $field => $label)
                            <div><dt>{{ $label }}</dt><dd>{{ $loan->{$field}?->format('d/m/Y H:i') ?? '—' }}</dd></div>
                        @endforeach
                    </dl>
                </div>
                <h2>Catatan</h2>
                <p class="notes">{{ $loan->notes ?: 'Belum ada catatan.' }}</p>
            </section>
            <section class="panel" style="margin-top:18px">
                <h2>Proses Peminjaman</h2>
                <div class="actions">
                    @if($loan->status === 'pending')
                        <form method="POST" action="{{ route('admin.loans.approve', $loan) }}" onsubmit="return confirmAdminAction(event, 'Persetujuan Peminjaman', 'Setujui pengajuan ini? Stok akan berkurang satu.', 'Ya, Setujui')">
                            @csrf
                            @method('PATCH')
                            <strong>Setujui pengajuan</strong>
                            <p class="subtitle">Satu eksemplar akan dialokasikan untuk peminjam.</p>
                            <button class="btn primary" type="submit" @disabled($loan->book->stock <= 0)>Setujui Peminjaman</button>
                            @if($loan->book->stock <= 0)<p>Stok habis. Pengajuan belum bisa disetujui.</p>@endif
                        </form>
                        <form method="POST" action="{{ route('admin.loans.reject', $loan) }}" onsubmit="return confirmAdminAction(event, 'Penolakan Peminjaman', 'Tolak pengajuan ini?', 'Ya, Tolak')">
                            @csrf
                            @method('PATCH')
                            <label class="field">Alasan penolakan<textarea name="notes" required maxlength="1000" rows="3">{{ old('notes') }}</textarea></label>
                            <button class="btn secondary" type="submit">Tolak Peminjaman</button>
                        </form>
                    @elseif($loan->status === 'approved')
                        <form method="POST" action="{{ route('admin.loans.pickup', $loan) }}" onsubmit="return confirmAdminAction(event, 'Konfirmasi Pengambilan', 'Konfirmasi bahwa buku sudah diambil?', 'Ya, Konfirmasi')">
                            @csrf
                            @method('PATCH')
                            <label class="field">Durasi peminjaman (hari)<input type="number" name="duration" min="1" max="30" required value="{{ old('duration', 7) }}"></label>
                            <button class="btn primary" type="submit">Konfirmasi Pengambilan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.loans.cancel', $loan) }}" onsubmit="return confirmAdminAction(event, 'Pembatalan Persetujuan', 'Batalkan persetujuan? Stok akan dikembalikan.', 'Ya, Batalkan')">
                            @csrf
                            @method('PATCH')
                            <label class="field">Alasan pembatalan<textarea name="notes" required maxlength="1000" rows="3">{{ old('notes') }}</textarea></label>
                            <button class="btn secondary" type="submit">Batalkan Persetujuan</button>
                        </form>
                    @elseif($loan->status === 'borrowed')
                        <form method="POST" action="{{ route('admin.loans.return', $loan) }}" onsubmit="return confirmAdminAction(event, 'Konfirmasi Pengembalian', 'Pastikan buku sudah diterima kembali. Konfirmasi pengembalian?', 'Ya, Kembalikan')">
                            @csrf
                            @method('PATCH')
                            <button class="btn primary" type="submit">Konfirmasi Pengembalian</button>
                        </form>
                    @else
                        <p>Proses peminjaman sudah selesai. Tidak ada tindakan lanjutan.</p>
                    @endif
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
    function confirmAdminAction(event, title, message, confirmText) {
        event.preventDefault();
        const form = event.currentTarget;
        if (form.dataset.submitting === 'true') return false;
        DAMRY.confirm({ title, message, confirmText }).then(confirmed => {
            if (!confirmed || form.dataset.submitting === 'true') return;
            form.dataset.submitting = 'true';
            HTMLFormElement.prototype.submit.call(form);
        });
        return false;
    }

    (async function showAdminFeedback() {
        if (!window.DAMRY) return;
        const alerts = document.querySelectorAll('.content > .alert');
        for (const alert of alerts) {
            const success = alert.classList.contains('success');
            const message = alert.innerText.trim();
            alert.hidden = true;
            await DAMRY.notify({
                type: success ? 'success' : 'error',
                title: success ? 'Berhasil' : 'Terjadi Kesalahan',
                message
            });
        }
    })();
</script>
</body>
</html>