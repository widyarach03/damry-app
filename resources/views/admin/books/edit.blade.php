<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - DAMRY</title>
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

        .book-form { padding: 24px; }
        .form-grid { display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 28px; }
        .fields { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 18px; }
        .field { min-width: 0; }
        .field.full { grid-column: 1 / -1; }
        .field label, .cover-field label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; }
        .field input, .field textarea { width: 100%; padding: 11px 12px; border: 1px solid #d8cccc; border-radius: 8px; font: inherit; font-size: 13px; }
        .field textarea { resize: vertical; min-height: 120px; }
        .cover-preview { width: 100%; height: 270px; object-fit: contain; background: #f5f0f0; border: 1px dashed #d8cccc; border-radius: 10px; margin-bottom: 12px; }
        .cover-field input { width: 100%; font-size: 11px; }
        .hint { font-size: 11px; color: var(--muted); margin-top: 6px; }
        .error { color: #b40013; font-size: 12px; margin-top: 5px; }
        .error-box { background: #fce5e7; color: #a30d20; padding: 14px 20px; margin-bottom: 16px; border-radius: 8px; font-size: 13px; }
        .error-box ul { padding-left: 20px; }
        .actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 24px; }
        .btn { display: inline-block; padding: 10px 20px; border: 1px solid #d8cccc; border-radius: 8px; text-decoration: none; color: var(--dark); background: white; font: inherit; font-size: 13px; cursor: pointer; }
        .btn.primary { background: var(--red); border-color: var(--red); color: white; }
        .nav-item:not(.disabled):hover { background: #50302e; }
        .nav-item.active:hover { background: var(--red); }
        @media (max-width: 768px) { .form-grid, .fields { grid-template-columns: 1fr; } .cover-preview { max-width: 220px; display: block; } .book-form { padding: 16px; } }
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
            <a class="nav-item active" href="{{ route('admin.books.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['books'] }}"/></svg>Kelola Buku</a>
            <a class="nav-item" href="{{ route('admin.loans.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['clock'] }}"/></svg>
                Kelola Peminjaman
            </a>
            <a class="nav-item" href="{{ route('admin.users.index') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['users'] }}"/></svg>
                Kelola Pengguna
            </a>
            <a class="nav-item" href="{{ route('admin.audit-logs.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="{{ $icons['log'] }}"/></svg>Audit Log</a>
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
                <div><h1>Edit Buku</h1><small>Kelola koleksi perpustakaan DAMRY</small></div>
            </div>
            <div class="account">
                <div class="avatar">A</div>
                <div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div>
            </div>
        </header>
        <div class="content">
            @if ($errors->any())
                <div class="error-box" role="alert">
                    <strong>Periksa kembali data buku.</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <section class="panel">
                <div class="panel-head">
                    <div><h2>Edit Informasi Buku</h2><p>Perbarui informasi buku yang sudah tersimpan.</p></div>
                    <a class="btn" href="{{ route('admin.books.index') }}">Kembali</a>
                </div>
                <form class="book-form" method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-grid">
                        <div class="cover-field">
                            <label for="image">Cover buku</label>
                            <img id="coverPreview" class="cover-preview" src="{{ $book->image ? asset('images/' . $book->image) : asset('images/logo.png') }}" alt="Preview cover buku" onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                            <p class="hint">JPG, JPEG, PNG, WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti cover.</p>
                            <p id="imageError" class="error" role="alert"></p>
                            @error('image') <p class="error">{{ $message }}</p> @enderror
                        </div>
                        <div class="fields">
                            <div class="field">
                                <label for="title">Judul buku *</label>
                                <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $book->title) }}">
                                @error('title') <p class="error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="author">Penulis *</label>
                                <input id="author" name="author" type="text" required maxlength="255" value="{{ old('author', $book->author) }}">
                                @error('author') <p class="error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="year">Tahun terbit</label>
                                <input id="year" name="year" type="number" min="1" max="{{ date('Y') }}" value="{{ old('year', $book->year) }}">
                                @error('year') <p class="error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="category">Kategori *</label>
                                <input id="category" name="category" type="text" required maxlength="255" list="categories" value="{{ old('category', $book->category) }}">
                                @error('category') <p class="error">{{ $message }}</p> @enderror
                            </div>
                            <div class="field">
                                <label for="stock">Stok tersedia *</label>
                                <input id="stock" name="stock" type="number" required min="0" max="100000" step="1" value="{{ old('stock', $book->stock) }}">
                                <p class="hint">Jumlah eksemplar yang tersedia saat ini, tidak termasuk buku yang sedang dipinjam atau sudah dipesan.</p>
                                @error('stock') <p class="error">{{ $message }}</p> @enderror
                            </div>
                            <datalist id="categories">
                                <option value="Filsafat">
                                <option value="Fantasi">
                                <option value="Fiksi">
                                <option value="Fiksi Politik">
                                <option value="Filsafat / Politik">
                                <option value="Hukum">
                            </datalist>
                            <div class="field full">
                                <label for="synopsis">Sinopsis</label>
                                <textarea id="synopsis" name="synopsis" maxlength="10000" rows="5">{{ old('synopsis', $book->synopsis) }}</textarea>
                                @error('synopsis') <p class="error">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="actions">
                        <a class="btn" href="{{ route('admin.books.index') }}">Batal</a>
                        <button class="btn primary" type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>
@include('components.notification')
<script>
    function confirmLogout(event) {
        event.preventDefault();
        const form = event.currentTarget;
        DAMRY.confirm({title: 'Konfirmasi Log Out', message: 'Keluar dari akun Admin?', confirmText: 'Ya, Keluar'}).then(confirmed => {
            if (confirmed) HTMLFormElement.prototype.submit.call(form);
        });
        return false;
    }

    function toggleSidebar(button) {
        const opened = document.getElementById('sidebar').classList.toggle('open');
        button.setAttribute('aria-expanded', String(opened));
    }
    const imageInput = document.getElementById('image');
    const preview = document.getElementById('coverPreview');
    const fallback = preview.src;
    const logo = {{ Illuminate\Support\Js::from(asset('images/logo.png')) }};
    preview.addEventListener('error', function () {
        if (preview.src !== logo) preview.src = logo;
    });
    let previewUrl = null;
    imageInput.addEventListener('change', function () {
        const error = document.getElementById('imageError');
        error.textContent = '';
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = null;
        preview.src = fallback;
        const file = this.files[0];
        if (!file) return;
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 2 * 1024 * 1024) {
            error.textContent = 'Pilih gambar JPG, PNG, atau WEBP maksimal 2 MB.';
            this.value = '';
            DAMRY.notify({type: 'error', title: 'Cover Tidak Valid', message: error.textContent});
            return;
        }
        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
    });
</script>
@if ($errors->any())
<script>
    DAMRY.notify({type: 'error', title: 'Periksa Data Buku', message: {{ Illuminate\Support\Js::from(implode("\n", $errors->all())) }}});
</script>
@endif
</body>
</html>