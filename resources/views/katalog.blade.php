<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog - Direct Action Movement</title>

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

        button, input, select {
            font: inherit;
        }

        button, a, select {
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: inherit;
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
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .heading {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .heading h1 {
            font-size: 30px;
            font-weight: 700;
            line-height: 1.2;
        }

        .heading p {
            font-size: 12px;
            color: #b6aaaa;
        }

        .compass {
            width: 45px;
            height: 45px;
            color: var(--red);
            flex-shrink: 0;
        }

        .auth-links {
            display: flex;
            align-items: center;
            gap: 18px;
            font-size: 13px;
            flex-wrap: wrap;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        /* TOMBOL */

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 12px;
            background: var(--red);
            color: white;
            padding: 8px 25px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            transition: 0.2s;
        }

        .btn:hover {
            background: #c90012;
        }

        .btn.secondary {
            background: #666;
        }

        .btn.secondary:hover {
            background: #444;
        }

        .auth-links .btn {
            min-width: 115px;
            font-size: 13px;
        }

        /* SIDEBAR */

        .sidebar {
            background: var(--dark);
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            padding: 28px 16px 15px;
            min-height: 0;
            overflow: auto;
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

        .menu-link.active {
            background: var(--red);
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
        }

        .submenu a:hover {
            background: var(--red);
        }

        .submenu svg {
            width: 19px;
            height: 19px;
            flex-shrink: 0;
        }

        .about-link {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 9px;
            padding-top: 20px;
            font-size: 15px;
            color: #d0c5c5;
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
            min-height: 0;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* BANNER */

        .banner {
            background: #d2cccc;
            border: 1px solid #e98484;
            border-radius: 13px;
            padding: 15px 20px;
            flex-shrink: 0;
        }

        .tag {
            display: inline-block;
            background: #d9aaaa;
            border: 1px solid #a77c7c;
            border-radius: 9px;
            padding: 4px 14px;
            font-size: 12px;
            font-weight: 700;
        }

        .banner p {
            font-size: 14px;
            line-height: 1.5;
            margin: 15px 0 22px;
        }

        .banner-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* SEARCH DAN FILTER */

        .filters {
            background: #d8d8d8;
            border-radius: 12px;
            padding: 10px 15px;
            flex-shrink: 0;
        }

        .search-box {
            width: 100%;
            height: 35px;
            display: flex;
            align-items: center;
            gap: 8px;
            background: #c3bfbf;
            border: 1px solid #999;
            border-radius: 25px;
            padding: 5px 12px;
        }

        .search-box svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .search-box input {
            width: 100%;
            min-width: 0;
            background: transparent;
            border: none;
            outline: none;
            font-size: 13px;
        }

        .search-box input::placeholder {
            color: #555;
        }

        .category {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
            font-size: 12px;
        }

        .category select {
            border: none;
            outline: none;
            background: transparent;
            color: #333;
            max-width: 75%;
            font-size: 12px;
        }

        /* KOLEKSI BUKU */

        .collection {
            min-height: 0;
            min-width: 0;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            overscroll-behavior: contain;
            background: #d8d8d8;
            border-radius: 12px;
            padding: 15px;
            scrollbar-width: thin;
        }

        .books {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            justify-content: start;
            align-items: stretch;
            gap: 15px;
        }

        .book {
            width: 100%;
            max-width: none;
            min-width: 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            text-align: left;
        }

        .book[hidden] {
            display: none;
        }

        .book img {
            display: block;
            width: 100%;
            height: 210px;
            object-fit: contain;
            background: #eeeeee;
        }

        .book-info {
            padding: 8px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .book h3 {
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
        }

        .book p {
            font-size: 10px;
            color: #666;
            margin: 4px 0;
        }

        .book button {
            width: 100%;
            border: none;
            background: var(--red);
            color: white;
            border-radius: 7px;
            padding: 5px;
            font-size: 11px;
            margin-top: auto;
            transition: 0.2s;
        }

        .book button:hover {
            background: #c90012;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #555;
            font-size: 13px;
        }

        /* POPUP DETAIL BUKU */

        #bookModal {
            width: min(650px, calc(100vw - 40px));
            max-height: 85dvh;
            overflow-y: auto;
            border: 1px solid #bdbdbd;
            border-radius: 15px;
            padding: 30px 22px;
            margin: auto;
            background: #f8f8f8;
            color: #222;
            box-shadow: 0 8px 30px rgba(0,0,0,.3);
            text-align: left;
        }
        #bookModal::backdrop { background: rgba(0,0,0,.55); }
        #bookModal .modal-top { display: flex; align-items: flex-start; gap: 18px; }
        #bookModal #modalCover { width: 145px; flex: 0 0 145px; aspect-ratio: 3 / 5; object-fit: contain; border-radius: 9px; }
        #bookModal .modal-details { flex: 1; min-width: 0; padding-right: 8px; font-size: 14px; line-height: 1.55; overflow-wrap: anywhere; }
        #bookModal h2 { font-size: 19px; color: var(--dark); margin: 0 0 8px; padding-right: 15px; line-height: 1.3; }
        #bookModal p { margin: 0 0 4px; }
        #bookModal .btn { margin-top: 10px; font-size: 13px; padding: 8px 15px; }
        #bookModal .close { position: absolute; top: 10px; right: 13px; width: 28px; height: 28px; border: 0; background: transparent; color: var(--red); font-size: 25px; line-height: 1; }
        #bookModal .close:hover { color: #c90016; }
        @media (max-width: 650px) {
            #bookModal { width: calc(100vw - 24px); padding: 35px 14px 18px; max-height: 88dvh; }
            #bookModal .modal-top { gap: 12px; }
            #bookModal #modalCover { width: 105px; flex-basis: 105px; }
            #bookModal .modal-details { font-size: 12px; }
            #bookModal h2 { font-size: 16px; }
        }
        @media (max-width: 370px) {
            #bookModal .modal-top { flex-direction: column; align-items: center; }
            #bookModal #modalCover { flex-basis: auto; }
            #bookModal .modal-details { width: 100%; }
        }

        /* RESPONSIVE */

        .mobile-menu {
            display: none;
        }

        @media (max-height: 750px) and (min-width: 769px) {

            .dashboard {
                grid-template-rows: 95px minmax(0, 1fr);
            }

            .banner {
                padding: 10px 15px;
            }

            .banner p {
                margin: 8px 0 12px;
            }

            .filters {
                padding: 8px 12px;
            }

            .sidebar {
                padding-top: 15px;
            }

            .menu-link {
                padding-top: 7px;
                padding-bottom: 7px;
            }

            .collection {
                padding: 12px;
            }

            .book img {
                height: 180px;
            }
        }

        @media (max-width: 1050px) {

            .dashboard {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .books {
                grid-template-columns: repeat(auto-fill, minmax(115px, 1fr));
                gap: 12px;
            }

            .book {
                max-width: none;
            }
        }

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

            .header {
                flex-wrap: wrap;
            }

            .heading h1 {
                font-size: 25px;
            }

            .collection {
                overflow: visible;
            }

            .books {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                justify-items: center;
                gap: 12px;
            }

            .book {
                max-width: none;
            }

            .book img {
                height: 180px;
            }

            .banner p {
                font-size: 13px;
            }

            .btn {
                font-size: 12px;
                padding: 8px 14px;
            }
        }
        .modal-actions { display: flex; justify-content: flex-start; gap: 10px; flex-wrap: wrap; }
        .modal-actions button:disabled { background: #777; cursor: not-allowed; }
        .modal-actions .liked { background: var(--dark); }
        #bookModal .modal-synopsis { text-align: justify; border-top: 1px solid #ccc; margin-top: 18px; padding-top: 14px; font-size: 16px; line-height: 1.55; overflow-wrap: anywhere; }
        @media (max-width: 650px) { #bookModal .modal-synopsis { font-size: 13px; } }
        #modalMessage { overflow-wrap: anywhere; }
    </style>
</head>

<body>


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

            <div class="heading">

                <svg class="compass"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5">

                    <circle cx="12" cy="12" r="10"/>
                    <path d="M16 8l-3 5-5 3 3-5z"/>

                </svg>

                <div>
                    <h1>Katalog</h1>
                    <p>Komunitas Baca Buku Gratis</p>
                </div>

            </div>

            <div class="auth-links">

                @guest

                    <a href="{{ route('register') }}"
                       class="register-link">

                        Daftar Akun Baru

                    </a>

                    <a href="{{ route('login') }}"
                       class="btn">

                        Masuk

                    </a>

                @else

                    <a href="{{ url('/profil') }}"
                       class="btn">

                        Profil Saya

                    </a>

                @endguest

            </div>

        </header>

        {{-- SIDEBAR --}}
        <aside class="sidebar" id="sidebar">

            <nav class="menu">

                {{-- BERANDA --}}
                <a href="{{ auth()->check() ? url('/berandas') : url('/beranda') }}"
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
                <a href="{{ url('/katalog') }}"
                   class="menu-link active">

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

                {{-- ACCOUNT --}}
                @guest
                <button type="button"
                        class="menu-link account-button"
                        aria-expanded="true"
                        onclick="toggleAccount(this)">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <circle cx="12" cy="6" r="4"/>
                        <path d="M5 15c0-3 14-3 14 0v3c0 5-14 5-14 0z"/>

                    </svg>

                    Account

                    <span class="account-arrow"
                          id="accountArrow">
                        ⌄
                    </span>

                </button>
                @endguest

                <div class="submenu" id="accountMenu">

                    @guest
                    <a href="{{ route('register') }}">
                        <span>›</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M2 22v-3a7 7 0 0 1 14 0v3M19 8v8M15 12h8"/>
                        </svg>
                        Create Account
                    </a>
                    @else

                    {{-- PINJAMAN --}}
                    <a href="{{ url('/pinjaman') }}">

                        <span>›</span>

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.6">

                            <rect x="5" y="3"
                                  width="14" height="18"
                                  rx="1"/>

                            <path d="M9 3v7l3-2 3 2V3"/>

                        </svg>

                        Pinjaman

                    </a>

                    {{-- RIWAYAT --}}
                    <a href="{{ url('/riwayat') }}">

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
                    <a href="{{ url('/profil') }}">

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

                    @endguest

                </div>

            </nav>

            {{-- TENTANG KAMI --}}
            <a href="{{ url('/tentang-kami') }}"
               class="about-link">

                <img src="{{ asset('images/logo.png') }}"
                     alt="Logo DAM">

                <span>Tentang kami</span>

            </a>

        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="main-content">

            {{-- BANNER --}}
            <section class="banner">

                <span class="tag">
                    Akses Publik Bebas Jelajahi
                </span>

                <p>
                    Jelajahi berbagai pilihan koleksi buku filsafat,
                    politik, sejarah, dan literatur kritis secara gratis.

                    @guest
                        Silakan masuk ke akun Anda untuk melakukan
                        peminjaman.
                    @endguest
                </p>

                <div class="banner-actions">

                    <a href="{{ auth()->check() ? '#collection' : route('login') }}"
                       class="btn">

                        Pinjam Buku Sekarang

                    </a>

                    <button type="button"
                            class="btn secondary"
                            onclick="showCollection()">

                        Lihat Koleksi

                    </button>

                </div>

            </section>

            {{-- SEARCH DAN FILTER --}}
            <section class="filters">

                <div class="search-box">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">

                        <circle cx="10" cy="10" r="7"/>
                        <path d="M15 15l6 6"/>

                    </svg>

                    <input type="search"
                           id="searchInput"
                           placeholder="Cari judul atau penulis buku"
                           aria-label="Cari judul atau penulis buku"
                           autocomplete="off">

                </div>

                <div class="category">

                    <label for="category">
                        Kategori:
                    </label>

                    <select id="category">

                        <option value="">
                            Semua Buku
                        </option>

                        <option value="Filsafat">
                            Filsafat
                        </option>

                        <option value="Politik">
                            Politik
                        </option>

                        <option value="Fiksi">
                            Fiksi
                        </option>

                        <option value="Hukum">Hukum</option>

                        <option value="Fantasi">
                            Fantasi
                        </option>

                    </select>

                </div>

            </section>

            {{-- KOLEKSI BUKU --}}
            <section class="collection" id="collection">

                <div class="books">

                    @foreach ($books as $book)

                        <article class="book"
                                 data-id="{{ $book->id }}"
                                 data-year="{{ $book->year }}"
                                 data-stock="{{ $book->stock }}"
                                 data-synopsis="{{ $book->synopsis }}"
                                 data-favorite-url="{{ route('favorites.toggle', $book) }}"
                                 data-loan-url="{{ route('loans.store', $book) }}"
                                 data-title="{{ $book->title }}"
                                 data-author="{{ $book->author }}"
                                 data-category="{{ $book->category }}">

                            <img src="{{ asset('images/' . ($book->image ?: 'logo.png')) }}"
                                 alt="{{ $book->title }}"
                                 onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">

                            <div class="book-info">

                                <h3>
                                    {{ $book->title }}
                                </h3>

                                <p>
                                    {{ $book->author }}
                                </p>

                                <p>
                                    {{ $book->category }}
                                </p>

                                <button type="button"
                                        onclick="viewBook(this)">

                                    Lihat

                                </button>

                            </div>

                        </article>

                    @endforeach

                </div>

                {{-- HASIL PENCARIAN KOSONG --}}
                <p class="empty" id="empty" hidden>

                    Buku yang kamu cari tidak ditemukan.

                </p>

            </section>

        </main>

    </div>

    {{-- POPUP DETAIL BUKU --}}
    <dialog id="bookModal" aria-labelledby="modalTitle">

        <button type="button"
                class="close"
                aria-label="Tutup detail buku"
                onclick="closeModal()">

            ×

        </button>

        <div class="modal-top">
        <img id="modalCover" alt="Cover buku">
        <div class="modal-details">

        <h2 id="modalTitle"></h2>

        <p id="modalAuthor"></p>

        <p id="modalCategory"></p>
        <p id="modalYear"></p>
        <p id="modalStock"></p>

        @guest

            <a href="{{ route('login') }}"
               class="btn">

                Masuk untuk Meminjam

            </a>

        @else

            <div class="modal-actions">
                <button type="button" class="btn" id="favoriteButton" onclick="toggleFavorite()">♡ Sukai</button>
                <button type="button" class="btn" id="loanButton" onclick="requestLoan()">Pinjam</button>
            </div>
            <p id="modalMessage" role="status"></p>

        @endguest

        </div>
        </div>

        <div class="modal-synopsis">
            <strong>Sinopsis</strong>
            <p id="modalSynopsis"></p>
        </div>
    </dialog>

    @include('components.notification')

    <script>
        const favoriteIds = new Set(@json($favoriteIds).map(String));
        const activeLoanIds = new Set(@json($activeLoanIds).map(String));
        const pendingIds = new Set();
        const busyIds = new Set();
        let selectedBook = null;

        function updateActions() {
            if (!selectedBook) return;
            const id = selectedBook.dataset.id;
            const favorite = document.getElementById('favoriteButton');
            const loan = document.getElementById('loanButton');
            if (!favorite || !loan) return;
            const liked = favoriteIds.has(id);
            const active = activeLoanIds.has(id);
            const unavailable = Number(selectedBook.dataset.stock) <= 0;
            favorite.textContent = liked ? '♥ Disukai' : '♡ Sukai';
            favorite.classList.toggle('liked', liked);
            favorite.setAttribute('aria-pressed', String(liked));
            favorite.disabled = busyIds.has(id);
            loan.textContent = pendingIds.has(id) ? 'Diajukan' : active ? 'Pinjaman aktif' : unavailable ? 'Stok habis' : 'Pinjam';
            loan.disabled = active || unavailable || busyIds.has(id);
        }

        async function sendBookAction(kind) {
            const book = selectedBook;
            if (!book) return;
            const id = book.dataset.id;
            if (busyIds.has(id)) return;
            if (kind === 'loan' && (activeLoanIds.has(id) || Number(book.dataset.stock) <= 0)) return;
            busyIds.add(id);
            updateActions();
            const message = document.getElementById('modalMessage');
            if (message) message.textContent = '';
            try {
                if (kind === 'loan') {
                    const confirmed = await DAMRY.confirm({
                        title: 'Konfirmasi Peminjaman',
                        message: 'Ajukan peminjaman buku "' + book.dataset.title + '"?',
                        confirmText: 'Ya, Pinjam'
                    });
                    if (!confirmed) return;
                }
                if (message) message.textContent = 'Memproses...';
                const response = await fetch(kind === 'favorite' ? book.dataset.favoriteUrl : book.dataset.loanUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                if (response.status === 401 || response.status === 419) {
                    throw new Error('Sesi berakhir. Muat ulang halaman atau masuk kembali.');
                }
                const data = await response.json();
                if (!response.ok || !data.success) throw new Error(data.message || 'Permintaan gagal.');
                if (kind === 'favorite') {
                    if (data.liked) favoriteIds.add(id);
                    else favoriteIds.delete(id);
                } else {
                    activeLoanIds.add(id);
                    pendingIds.add(id);
                }
                if (selectedBook === book && message) message.textContent = '';
                await DAMRY.notify({
                    type: 'success',
                    title: kind === 'loan' ? 'Pengajuan Berhasil' : (data.liked ? 'Favorit Ditambahkan' : 'Favorit Dihapus'),
                    message: data.message || (kind === 'loan' ? 'Pengajuan peminjaman berhasil dikirim.' : (data.liked ? 'Buku ditambahkan ke favorit.' : 'Buku dihapus dari favorit.'))
                });
            } catch (error) {
                if (selectedBook === book && message) message.textContent = '';
                await DAMRY.notify({ type: 'error', title: 'Permintaan Gagal', message: error.message || 'Terjadi kesalahan. Coba lagi.' });
            } finally {
                busyIds.delete(id);
                updateActions();
            }
        }

        function toggleFavorite() { return sendBookAction('favorite'); }
        function requestLoan() { return sendBookAction('loan'); }


        // MEMBUKA SIDEBAR MOBILE
        function toggleSidebar() {

            document.getElementById('sidebar')
                .classList.toggle('open');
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

        // MELIHAT KOLEKSI BUKU
        function showCollection() {

            const collection =
                document.getElementById('collection');

            collection.scrollTop = 0;

            collection.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }

        // PENCARIAN DAN FILTER BUKU
        function filterBooks() {

            const keyword = document
                .getElementById('searchInput')
                .value
                .toLowerCase()
                .trim();

            const category = document
                .getElementById('category')
                .value
                .toLowerCase();

            const books =
                document.querySelectorAll('.book');

            let totalFound = 0;

            books.forEach(function (book) {

                const title =
                    book.dataset.title.toLowerCase();

                const author =
                    book.dataset.author.toLowerCase();

                const bookCategory =
                    book.dataset.category.toLowerCase();

                const matchKeyword =
                    title.includes(keyword) ||
                    author.includes(keyword);

                const matchCategory =
                    category === '' ||
                    bookCategory.includes(category);

                if (matchKeyword && matchCategory) {

                    book.hidden = false;

                    totalFound++;

                } else {

                    book.hidden = true;
                }
            });

            document.getElementById('empty').hidden =
                totalFound !== 0;
        }

        // PENCARIAN OTOMATIS
        document.getElementById('searchInput')
            .addEventListener('input', filterBooks);

        // FILTER KATEGORI
        document.getElementById('category')
            .addEventListener('change', filterBooks);

        // MEMBUKA DETAIL BUKU
        function viewBook(button) {

            const book =
                button.closest('.book');

            document.getElementById('modalCover').src =
                book.querySelector('img').src;

            document.getElementById('modalTitle').textContent =
                book.dataset.title;

            document.getElementById('modalAuthor').textContent =
                'Penulis: ' + book.dataset.author;

            document.getElementById('modalCategory').textContent =
                'Kategori: ' + (book.dataset.category || '—');

            selectedBook = book;
            document.getElementById('modalYear').textContent = 'Tahun terbit: ' + (book.dataset.year || '—');
            document.getElementById('modalStock').textContent = 'Stok tersedia: ' + book.dataset.stock;
            document.getElementById('modalSynopsis').textContent = book.dataset.synopsis || 'Sinopsis belum tersedia.';
            const message = document.getElementById('modalMessage');
            if (message) message.textContent = '';
            updateActions();

            document.getElementById('bookModal')
                .showModal();
        }

        filterBooks();

        // MENUTUP DETAIL BUKU
        function closeModal() {

            document.getElementById('bookModal')
                .close();
        }

        // MENUTUP POPUP KETIKA KLIK DI LUAR
        document.getElementById('bookModal')
            .addEventListener('click', function (event) {

                if (event.target === this) {

                    const rect = this.getBoundingClientRect();

                    const outside =
                        event.clientX < rect.left ||
                        event.clientX > rect.right ||
                        event.clientY < rect.top ||
                        event.clientY > rect.bottom;

                    if (outside) {
                        closeModal();
                    }
                }
            });

    </script>

</body>
</html>