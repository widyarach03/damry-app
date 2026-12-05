<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Audit Log | DAMRY Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
:root { --dark: #24100f; --red: #ed071b; --muted: #746b6b; --line: #e8e1e1; }
body { font-family: Poppins, sans-serif; background: #f6f4f4; color: var(--dark); }
button, input, select { font: inherit; }
.layout { display: grid; grid-template-columns: 245px minmax(0,1fr); height: 100dvh; }
.sidebar { background: var(--dark); color: white; padding: 26px 16px; display: flex; flex-direction: column; overflow-y: auto; }
.brand { display: flex; align-items: center; gap: 12px; padding: 0 8px 28px; }
.brand img { width: 48px; height: 48px; object-fit: contain; }
.brand h2 { font-size: 26px; line-height: 1.1; }
.brand h2 span { color: var(--red); }
.brand small { font-size: 10px; color: #c9baba; }
.nav-label { color: #c9baba; font-size: 10px; letter-spacing: 1.5px; margin: 15px 12px 9px; }
.nav-item { display: flex; align-items: center; gap: 12px; padding: 13px 12px; border-radius: 9px; color: white; text-decoration: none; font-size: 13px; margin-bottom: 5px; }
.nav-item svg { width: 20px; height: 20px; flex-shrink: 0; }
.nav-item:hover { background: #50302e; }
.nav-item.active { background: var(--red); font-weight: 600; }
.sidebar-bottom { margin-top: auto; padding-top: 25px; }
.logout { width: 100%; background: transparent; border: 1px solid #765454; color: white; padding: 11px; border-radius: 9px; cursor: pointer; }
.workspace { min-width: 0; overflow: auto; }
.topbar { display: flex; align-items: center; justify-content: space-between; gap: 15px; background: white; padding: 17px 28px; border-bottom: 1px solid var(--line); }
.topbar h1 { font-size: 19px; }
.topbar small { color: var(--muted); font-size: 11px; }
.account, .top-title { display: flex; align-items: center; gap: 12px; }
.avatar { width: 39px; height: 39px; border-radius: 50%; background: #fce5e7; color: #b40013; display: grid; place-items: center; font-weight: 700; flex-shrink: 0; }
.account strong { display: block; font-size: 12px; overflow-wrap: anywhere; }
.mobile-toggle { display: none; background: none; border: none; font-size: 25px; cursor: pointer; }
.content { padding: 24px 28px; max-width: 1600px; margin: auto; }
.intro { background: var(--dark); color: white; border-radius: 14px; padding: 23px; margin-bottom: 20px; border-left: 6px solid var(--red); }
.intro h2 { font-size: 21px; margin-bottom: 5px; }
.intro p { font-size: 12px; color: #e1d5d5; }
.stats { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 12px; margin-bottom: 20px; }
.stat { background: white; border: 1px solid var(--line); border-radius: 11px; padding: 16px; }
.stat span { display: block; font-size: 11px; color: var(--muted); }
.stat strong { display: block; font-size: 27px; margin-top: 4px; }
.panel { background: white; border: 1px solid var(--line); border-radius: 13px; padding: 20px; }
.panel h2 { font-size: 17px; }
.subtitle { font-size: 12px; color: var(--muted); margin: 4px 0 16px; }
.filters { display: flex; flex-wrap: wrap; align-items: end; gap: 10px; margin-bottom: 18px; }
.field { display: grid; gap: 5px; font-size: 11px; font-weight: 500; }
.search { flex: 1 1 230px; }
input, select { border: 1px solid #ded6d6; border-radius: 8px; padding: 10px 12px; font-size: 12px; background: white; color: var(--dark); width: 100%; }
.btn { display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--line); border-radius: 8px; padding: 10px 14px; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; color: var(--dark); background: white; }
.primary { background: var(--red); color: white; border-color: var(--red); }
.table-wrap { overflow-x: auto; }
table { border-collapse: collapse; width: 100%; min-width: 740px; text-align: left; font-size: 12px; }
th { background: #f8f5f5; color: var(--muted); font-size: 11px; font-weight: 600; }
th, td { padding: 13px 10px; border-bottom: 1px solid #eee8e8; vertical-align: top; }
td small { display: block; color: var(--muted); font-size: 10px; }
.description { min-width: 230px; overflow-wrap: anywhere; white-space: pre-wrap; }
.tag { display: inline-block; padding: 5px 9px; border-radius: 20px; font-size: 11px; background: #fce5e7; color: #a30d20; }
.empty { padding: 35px; text-align: center; color: var(--muted); }
.pagination { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-top: 17px; font-size: 11px; color: var(--muted); }
.page-buttons { display: flex; align-items: center; gap: 8px; }
.disabled-btn { opacity: .45; cursor: default; }
@media(max-width:768px) { .layout { display:block; height:auto; min-height:100dvh; } .sidebar { display:none; } .sidebar.open { display:flex; } .mobile-toggle { display:block; } .workspace { overflow:visible; } .topbar { padding:14px; } .content { padding:16px; } .stats { grid-template-columns:repeat(2,minmax(0,1fr)); } .account strong { max-width:100px; } .topbar h1 { font-size:15px; } .panel { padding:14px; } }
</style>
</head>
<body>
@php
    $menus = [
        ['Dashboard', 'admin.dashboard', 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z'],
        ['Kelola Buku', 'admin.books.index', 'M4 3h7v18H4z M14 3h6v18h-6z M4 7h7 M14 7h6'],
        ['Kelola Peminjaman', 'admin.loans.index', 'M12 2a10 10 0 1 0 0 20a10 10 0 0 0 0-20 M12 6v6l4 2'],
        ['Kelola Pengguna', 'admin.users.index', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 3a4 4 0 1 0 0 8a4 4 0 0 0 0-8 M17 4a4 4 0 0 1 0 8 M22 21v-2a4 4 0 0 0-4-4'],
        ['Audit Log', 'admin.audit-logs.index', 'M5 3h14v18H5z M8 8h8 M8 12h8 M8 16h5'],
    ];
@endphp
<div class="layout">
    <aside class="sidebar" id="sidebar">
        <div class="brand"><img src="{{ asset('images/logo.png') }}" alt="Logo DAMRY"><div><h2>DAM<span>RY</span></h2><small>ADMIN PANEL</small></div></div>
        <nav aria-label="Menu Admin">
            @foreach($menus as $i => $menu)
                @if($i === 0)<p class="nav-label">UTAMA</p>@elseif($i === 1)<p class="nav-label">PENGELOLAAN</p>@endif
                <a class="nav-item {{ $i === 4 ? 'active' : '' }}" href="{{ route($menu[1]) }}" @if($i === 4) aria-current="page" @endif><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $menu[2] }}"/></svg>{{ $menu[0] }}</a>
            @endforeach
        </nav>
        <div class="sidebar-bottom"><form method="POST" action="{{ route('logout') }}" onsubmit="return confirmLogout(event)">@csrf<button class="logout" type="submit">Log Out</button></form></div>
    </aside>
    <main class="workspace">
        <header class="topbar"><div class="top-title"><button class="mobile-toggle" type="button" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" onclick="toggleSidebar(this)">&#9776;</button><div><h1>Audit Log</h1><small>Pengelolaan perpustakaan DAMRY</small></div></div><div class="account"><div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div><div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div></div></header>
        <div class="content">
            <section class="intro"><h2>Riwayat Aktivitas Admin</h2><p>Pantau perubahan data buku dan tindakan pengelolaan peminjaman.</p></section>
            <section class="stats" aria-label="Statistik aktivitas">
                @foreach([['Total aktivitas',$totalLogs],['Aktivitas hari ini',$todayLogs],['Aktivitas buku',$bookLogs],['Aktivitas peminjaman',$loanLogs]] as $stat)
                    <div class="stat"><span>{{ $stat[0] }}</span><strong>{{ $stat[1] }}</strong></div>
                @endforeach
            </section>
            <section class="panel">
                <h2>Daftar Aktivitas</h2><p class="subtitle">Catatan aktivitas admin ditampilkan dari yang terbaru.</p>
                <form class="filters" method="GET" action="{{ route('admin.audit-logs.index') }}">
                    <label class="field search">Cari aktivitas<input type="search" name="search" value="{{ $search }}" placeholder="Nama admin, tindakan, atau keterangan"></label>
                    <label class="field">Modul<select name="module"><option value="">Semua modul</option>@foreach(['Buku','Peminjaman'] as $option)<option value="{{ $option }}" @selected($module === $option)>{{ $option }}</option>@endforeach</select></label>
                    <button class="btn primary" type="submit">Cari / Filter</button><a class="btn" href="{{ route('admin.audit-logs.index') }}">Reset</a>
                </form>
                <div class="table-wrap"><table><thead><tr><th>ID</th><th>Waktu</th><th>Admin</th><th>Modul</th><th>Tindakan</th><th>Keterangan</th></tr></thead><tbody>
                    @forelse($logs as $log)
                        <tr><td>#{{ $log->id }}</td><td>{{ $log->created_at?->format('d/m/Y') ?? '—' }}<small>{{ $log->created_at?->format('H:i:s') }}</small></td><td>{{ $log->admin_name }}</td><td>{{ $log->module }}</td><td><span class="tag">{{ $log->action }}</span></td><td class="description">{{ $log->description }}</td></tr>
                    @empty
                        <tr><td colspan="6" class="empty">Belum ada aktivitas yang ditemukan.</td></tr>
                    @endforelse
                </tbody></table></div>
                <div class="pagination"><span>Menampilkan {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} aktivitas</span><div class="page-buttons">
                    @if($logs->onFirstPage())<span class="btn disabled-btn">Sebelumnya</span>@else<a class="btn" href="{{ $logs->previousPageUrl() }}">Sebelumnya</a>@endif
                    <span>{{ $logs->currentPage() }} / {{ $logs->lastPage() }}</span>
                    @if($logs->hasMorePages())<a class="btn" href="{{ $logs->nextPageUrl() }}">Selanjutnya</a>@else<span class="btn disabled-btn">Selanjutnya</span>@endif
                </div></div>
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
    DAMRY.confirm({
        title: 'Konfirmasi Logout',
        message: 'Apakah kamu yakin ingin keluar dari akun Admin?',
        confirmText: 'Ya, Keluar'
    }).then(confirmed => {
        if (confirmed) HTMLFormElement.prototype.submit.call(form);
    });
    return false;
}
</script>
</body>
</html>