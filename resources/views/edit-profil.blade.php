<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profil - Direct Action Movement</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --dark: #24100f;
            --red: #ed071b;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: white;
            color: #222;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        /* DASHBOARD */

        .dashboard {
            width: 100%;
            height: 100dvh;
            padding: 12px;
            display: grid;
            grid-template-columns: 250px minmax(0, 1fr);
            grid-template-rows: 125px minmax(0, 1fr);
            gap: 10px;
        }

        /* LOGO */

        .logo-box {
            background: var(--dark);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            gap: 10px;
        }

        .logo-box img {
            width: 55px;
            height: 55px;
            object-fit: contain;
        }

        .brand h2 {
            color: white;
            font-size: 27px;
            font-weight: 700;
            line-height: 1;
        }

        .brand h2 span {
            color: var(--red);
        }

        .brand p {
            color: #b6aaaa;
            font-size: 9px;
            margin-top: 5px;
        }

        /* HEADER */

        .header {
            background: var(--dark);
            border-radius: 15px;
            color: white;
            padding: 15px 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-title h1 {
            font-size: 36px;
            font-weight: 700;
            line-height: 1.2;
        }

        .header-title svg {
            width: 35px;
            height: 35px;
        }

        .header p {
            font-size: 15px;
            color: #e6dddd;
            margin-top: 5px;
        }

        /* SIDEBAR */

        .sidebar {
            background: var(--dark);
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            padding: 28px 16px 15px;
            min-height: 0;
            overflow-y: auto;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 20px;
            color: white;
            font-size: 17px;
            border-radius: 12px;
            transition: 0.2s;
        }

        .menu-link svg {
            width: 25px;
            height: 25px;
            flex-shrink: 0;
        }

        .menu-link:hover {
            background: var(--red);
        }

        .account-button {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
        }

        .account-arrow {
            margin-left: auto;
            transition: 0.2s;
        }

        .account-arrow.closed {
            transform: rotate(-90deg);
        }

        /* SUBMENU */

        .submenu {
            display: flex;
            flex-direction: column;
            padding-left: 25px;
        }

        .submenu.hidden {
            display: none;
        }

        .submenu a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 15px;
            padding: 7px 12px;
            border-radius: 12px;
            transition: 0.2s;
        }

        .submenu a.active,
        .submenu a:hover {
            background: var(--red);
        }

        .submenu svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        /* TENTANG KAMI */

        .about-link {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 9px;
            padding-top: 20px;
            color: #d0c5c5;
            font-size: 15px;
        }

        .about-link img {
            width: 35px;
            height: 35px;
            object-fit: contain;
        }

        .about-link span {
            text-decoration: underline;
        }

        /* KONTEN UTAMA */

        .main-content {
            min-width: 0;
            min-height: 0;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 0.8fr);
            gap: 25px;
            padding: 5px 15px;
            overflow-y: auto;
        }

        /* KARTU EDIT PROFIL */

        .profile-card {
            background: #dcdada;
            border-radius: 15px;
            padding: 15px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 0;
        }

        .profile-heading {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .profile-heading svg {
            width: 23px;
            height: 23px;
            color: white;
        }

        .profile-heading h2 {
            font-size: 21px;
            font-weight: 600;
        }

        /* FOTO PROFIL */

        .photo-wrapper {
            position: relative;
            width: 145px;
            height: 145px;
            margin: 0 auto 12px;
        }

        .profile-photo {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            background: #bcbcbc;
        }

        .camera-button {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: none;
            background: rgba(40, 40, 40, 0.7);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .camera-button svg {
            width: 21px;
            height: 21px;
        }

        .upload-btn {
            display: block;
            width: 100px;
            margin: 0 auto 15px;
            padding: 4px 15px;
            border: none;
            border-radius: 20px;
            background: white;
            color: #222;
            font-size: 12px;
            text-align: center;
            cursor: pointer;
            transition: 0.2s;
        }

        .upload-btn:hover {
            background: #f4b9b9;
        }

        #photoInput {
            display: none;
        }

        /* FORM EDIT PROFIL */

        .profile-form {
            width: 100%;
            max-width: 280px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 8px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 500;
            margin-left: 7px;
            margin-bottom: 3px;
        }

        .form-group input {
            width: 100%;
            height: 35px;
            padding: 5px 12px;
            border: 1px solid transparent;
            border-radius: 12px;
            background: #fffafa;
            color: #333;
            font-size: 12px;
            outline: none;
            transition: 0.2s;
        }

        .form-group input:focus {
            border-color: var(--red);
        }

        /* TOMBOL SIMPAN DAN BATAL */

        .form-actions {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 15px;
        }

        .form-btn {
            width: 110px;
            height: 32px;
            border: none;
            border-radius: 20px;
            background: white;
            color: #222;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
        }

        .form-btn:hover {
            background: var(--red);
            color: white;
        }

        /* PESAN ERROR */

        .error-message {
            width: 100%;
            background: #ffe1e1;
            border: 1px solid #e38b8b;
            border-radius: 8px;
            padding: 8px;
            margin-bottom: 10px;
            color: #a00000;
            font-size: 11px;
        }

        /* STATISTIK BUKU */

        .statistics {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 0 10px 25px;
        }

        .stat-card {
            width: 100%;
            max-width: 320px;
            min-height: 110px;
            background: var(--red);
            border: 1px solid #c90012;
            border-radius: 15px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            gap: 15px;
            box-shadow: 0 3px 4px rgba(0, 0, 0, 0.15);
        }

        .stat-card svg {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
        }

        .stat-label {
            flex: 1;
            font-size: 13px;
            font-weight: 500;
            line-height: 1.4;
        }

        .stat-number {
            font-size: 38px;
            font-weight: 600;
            line-height: 1;
        }

        /* MENU MOBILE */

        .mobile-menu {
            display: none;
        }

        /* RESPONSIVE LAYAR PENDEK */

        @media (max-height: 750px) and (min-width: 769px) {

            .dashboard {
                grid-template-rows: 95px minmax(0, 1fr);
            }

            .header-title h1 {
                font-size: 30px;
            }

            .header p {
                font-size: 13px;
            }

            .sidebar {
                padding-top: 15px;
            }

            .menu-link {
                padding-top: 7px;
                padding-bottom: 7px;
            }

            .profile-card {
                padding: 12px 15px;
            }

            .profile-heading {
                margin-bottom: 5px;
            }

            .profile-heading h2 {
                font-size: 18px;
            }

            .photo-wrapper {
                width: 110px;
                height: 110px;
                margin-bottom: 8px;
            }

            .upload-btn {
                margin-bottom: 8px;
            }

            .form-group {
                margin-bottom: 5px;
            }

            .form-group input {
                height: 30px;
            }

            .form-actions {
                margin-top: 10px;
            }

            .stat-card {
                min-height: 90px;
                padding: 15px;
            }

            .stat-number {
                font-size: 32px;
            }

            .stat-card svg {
                width: 32px;
                height: 32px;
            }
        }

        /* RESPONSIVE TABLET */

        @media (max-width: 1050px) {

            .dashboard {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .main-content {
                gap: 15px;
                padding: 5px;
            }

            .statistics {
                padding-left: 0;
                padding-right: 0;
            }

            .stat-card {
                gap: 8px;
                padding: 12px;
            }

            .stat-label {
                font-size: 11px;
            }

            .stat-number {
                font-size: 30px;
            }
        }

        /* RESPONSIVE HP */

        @media (max-width: 768px) {

            html, body {
                height: auto;
                overflow: auto;
            }

            .dashboard {
                height: auto;
                min-height: 100dvh;
                display: flex;
                flex-direction: column;
            }

            .logo-box {
                justify-content: flex-start;
            }

            .mobile-menu {
                display: block;
                margin-left: auto;
                background: transparent;
                color: white;
                border: none;
                font-size: 26px;
            }

            .sidebar {
                display: none;
            }

            .sidebar.open {
                display: flex;
            }

            .header-title h1 {
                font-size: 27px;
            }

            .header p {
                font-size: 12px;
            }

            .main-content {
                display: flex;
                flex-direction: column;
                padding: 0;
                overflow: visible;
            }

            .profile-card {
                padding: 20px;
            }

            .statistics {
                padding: 0;
                gap: 12px;
            }

            .stat-card {
                max-width: 100%;
                min-height: 85px;
            }

            .about-link {
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>

    @php
        $user = auth()->user();

        $photo = $user->profile_photo
            ? asset('storage/' . $user->profile_photo)
            : asset('images/logo.png');
    @endphp

    <div class="dashboard">

        {{-- LOGO --}}
        <div class="logo-box">

            <img src="{{ asset('images/logo.png') }}"
                 alt="Logo DAMRY">

            <div class="brand">

                <h2>DAM<span>RY</span></h2>

                <p>Direct Action Movement</p>

            </div>

            <button type="button"
                    class="mobile-menu"
                    aria-label="Buka menu"
                    onclick="toggleSidebar()">

                ☰

            </button>

        </div>

        {{-- HEADER --}}
        <header class="header">

            <div class="header-title">

                <h1>Edit Profil</h1>

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.7">

                    <circle cx="12" cy="6" r="4"/>

                    <path d="M5 15c0-3 14-3 14 0v3c0 5-14 5-14 0z"/>

                </svg>

            </div>

            <p>
                Pastikan data diri dan kontakmu selalu terbaru!
            </p>

        </header>

        {{-- SIDEBAR --}}
        <aside class="sidebar" id="sidebar">

            <nav class="menu">

                {{-- BERANDA --}}
                <a href="{{ route('berandas') }}"
                   class="menu-link">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <path d="M2 11L12 2l10 9"/>

                        <path d="M5 9v13h5v-8h4v8h5V9"/>

                    </svg>

                    Beranda

                </a>

                {{-- KATALOG --}}
                <a href="{{ route('katalog') }}"
                   class="menu-link">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.5">

                        <path d="M12 5C8 2 4 3 1 4v17c4-2 8-2 11 0"/>

                        <path d="M12 5c4-3 8-2 11-1v17c-4-2-8-2-11 0"/>

                        <path d="M12 5v16"/>

                    </svg>

                    Katalog

                </a>


                {{-- SUBMENU ACCOUNT --}}
                <div class="submenu" id="accountMenu">

                    {{-- PINJAMAN --}}
                    <a href="{{ route('pinjaman') }}">

                        <span>›</span>

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.6">

                            <rect x="5"
                                  y="3"
                                  width="14"
                                  height="18"
                                  rx="1"/>

                            <path d="M9 3v7l3-2 3 2V3"/>

                        </svg>

                        Pinjaman

                    </a>

                    {{-- RIWAYAT --}}
                    <a href="{{ route('riwayat') }}">

                        <span>›</span>

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.6">

                            <path d="M3 12a9 9 0 1 1 9 9"/>

                            <path d="M3 5v7h7"/>

                            <path d="M12 6v6l5 3"/>

                        </svg>

                        Riwayat

                    </a>

                    {{-- PROFIL --}}
                    <a href="{{ route('profil') }}"
                       class="active">

                        <span>›</span>

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.6">

                            <circle cx="12" cy="6" r="4"/>

                            <path d="M5 15c0-3 14-3 14 0v3c0 5-14 5-14 0z"/>

                        </svg>

                        Profil

                    </a>

                </div>

            </nav>

            {{-- TENTANG KAMI --}}
            <a href="{{ route('tentang-kami') }}"
               class="about-link">

                <img src="{{ asset('images/logo.png') }}"
                     alt="Logo DAM">

                <span>Tentang kami</span>

            </a>

        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="main-content">

            {{-- KARTU EDIT PROFIL --}}
            <section class="profile-card">

                <div class="profile-heading">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="12" cy="6" r="4"/>

                        <path d="M5 15c0-3 14-3 14 0v3c0 5-14 5-14 0z"/>

                    </svg>

                    <h2>Profil Saya</h2>

                </div>

                {{-- FORM EDIT PROFIL --}}
                <form class="profile-form"
                      method="POST"
                      action="{{ url('/profil/update') }}"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')

                    {{-- FOTO PROFIL --}}
                    <div class="photo-wrapper">

                        <img src="{{ $photo }}"
                             alt="Foto Profil"
                             class="profile-photo"
                             id="profilePreview">

                        <button type="button"
                                class="camera-button"
                                aria-label="Ganti foto profil"
                                onclick="choosePhoto()">

                            <svg viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8">

                                <path d="M3 7h4l2-3h6l2 3h4v14H3z"/>

                                <circle cx="12" cy="13" r="4"/>

                            </svg>

                        </button>

                    </div>

                    {{-- INPUT FOTO --}}
                    <input type="file"
                           name="profile_photo"
                           id="photoInput"
                           accept="image/jpeg,image/png,image/webp"
                           onchange="previewPhoto(event)">

                    <label for="photoInput"
                           class="upload-btn">

                        Unggah

                    </label>

                    {{-- NAMA LENGKAP --}}
                    <div class="form-group">

                        <label for="name">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               maxlength="255"
                               required>

                    </div>

                    {{-- EMAIL --}}
                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               maxlength="255"
                               required>

                    </div>

                    {{-- NOMOR HP --}}
                    <div class="form-group">

                        <label for="phone">
                            Phone Number
                        </label>

                        <input type="tel"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $user->phone) }}"
                               maxlength="20"
                               required>

                    </div>

                    {{-- TOMBOL SIMPAN DAN BATAL --}}
                    <div class="form-actions">

                        <button type="submit"
                                class="form-btn">

                            Simpan

                        </button>

                        <a href="{{ route('profil') }}"
                           class="form-btn">

                            Batal

                        </a>

                    </div>

                </form>

            </section>

            {{-- STATISTIK BUKU --}}
            <section class="statistics">

                {{-- BUKU FAVORIT --}}
                <div class="stat-card">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <path d="M12 5C8 2 4 3 1 4v17c4-2 8-2 11 0"/>

                        <path d="M12 5c4-3 8-2 11-1v17c-4-2-8-2-11 0"/>

                        <path d="M12 5v16"/>

                    </svg>

                    <span class="stat-label">
                        Favorit
                    </span>

                    <span class="stat-number">
                        {{ $favoriteCount ?? '—' }}
                    </span>

                </div>

                {{-- BUKU DIKEMBALIKAN --}}
                <div class="stat-card">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <path d="M12 5C8 2 4 3 1 4v17c4-2 8-2 11 0"/>

                        <path d="M12 5c4-3 8-2 11-1v17c-4-2-8-2-11 0"/>

                        <path d="M12 5v16"/>

                    </svg>

                    <span class="stat-label">

                        Buku di<br>
                        kembalikan

                    </span>

                    <span class="stat-number">
                        {{ $returnedCount ?? '—' }}
                    </span>

                </div>

                {{-- BUKU DIPINJAM --}}
                <div class="stat-card">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <path d="M12 5C8 2 4 3 1 4v17c4-2 8-2 11 0"/>

                        <path d="M12 5c4-3 8-2 11-1v17c-4-2-8-2-11 0"/>

                        <path d="M12 5v16"/>

                    </svg>

                    <span class="stat-label">

                        Buku di<br>
                        pinjam

                    </span>

                    <span class="stat-number">
                        {{ $borrowedCount ?? '—' }}
                    </span>

                </div>

            </section>

        </main>

    </div>

    <script>

        // MEMBUKA SIDEBAR MOBILE
        function toggleSidebar() {

            const sidebar =
                document.getElementById('sidebar');

            sidebar.classList.toggle('open');
        }

        // MEMBUKA DAN MENUTUP MENU ACCOUNT
        function toggleAccount(button) {

            const menu =
                document.getElementById('accountMenu');

            const arrow =
                document.getElementById('accountArrow');

            const hidden =
                menu.classList.toggle('hidden');

            arrow.classList.toggle('closed', hidden);

            button.setAttribute(
                'aria-expanded',
                String(!hidden)
            );
        }

        // MEMILIH FOTO PROFIL
        function choosePhoto() {

            document.getElementById('photoInput')
                .click();
        }

        // PREVIEW FOTO PROFIL
        function previewPhoto(event) {

            const input = event.target;

            const file = input.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                DAMRY.notify({ type: 'warning', title: 'Format Foto Tidak Sesuai', message: 'Foto harus berformat JPG, PNG, atau WEBP.' });

                input.value = '';

                return;
            }

            // MAKSIMAL UKURAN FOTO 2 MB
            if (file.size > 2 * 1024 * 1024) {

                DAMRY.notify({ type: 'warning', title: 'Ukuran Foto Terlalu Besar', message: 'Ukuran foto maksimal 2 MB.' });

                input.value = '';

                return;
            }

            const reader = new FileReader();

            reader.onload = function (e) {

                document.getElementById('profilePreview').src =
                    e.target.result;
            };

            reader.readAsDataURL(file);
        }

    </script>

    @include('components.notification')
    @if ($errors->any())
        <script>
            DAMRY.notify({
                type: 'error',
                title: 'Gagal Menyimpan Profil',
                message: {{ Illuminate\Support\Js::from(implode("\n", $errors->all())) }}
            });
        </script>
    @endif
</body>
</html>