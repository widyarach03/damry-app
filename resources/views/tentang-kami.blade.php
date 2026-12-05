<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tentang Kami - Direct Action Movement</title>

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

        button {
            font: inherit;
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
            padding: 20px;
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
            font-size: 30px;
            font-weight: 700;
            line-height: 1.2;
        }

        .header-title svg {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
        }

        .header p {
            font-size: 12px;
            font-weight: 400;
            line-height: 1.5;
            margin-top: 5px;
            color: #b6aaaa;
        }

        /* SIDEBAR */

        .sidebar {
            background: var(--dark);
            border-radius: 15px;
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

        /* SUBMENU ACCOUNT */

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
            padding: 8px;
            border-radius: 12px;
            font-size: 15px;
            color: #d0c5c5;
            transition: 0.2s;
        }

        .about-link img {
            width: 35px;
            height: 35px;
            object-fit: contain;
        }

        .about-link span {
            text-decoration: underline;
        }

        .about-link.active {
            background: var(--red);
            color: white;
        }

        .about-link:hover {
            background: var(--red);
            color: white;
        }

        /* KONTEN UTAMA */

        .main-content {
            min-width: 0;
            min-height: 0;
            background: #ededed;
            border-radius: 15px;
            padding: 20px 25px;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #888 #eee;
        }

        /* PROFIL KOMUNITAS */

        .about-section h2 {
            font-size: 28px;
            font-weight: 700;
            color: #111;
            line-height: 1.3;
        }

        .subtitle {
            font-size: 14px;
            font-weight: 400;
            color: #333;
            margin-bottom: 8px;
        }

        .description {
            font-size: 13px;
            font-weight: 400;
            line-height: 1.8;
            color: #252525;
            text-align: justify;
        }

        .description p {
            margin-bottom: 8px;
        }

        /* GARIS PEMBATAS */

        .divider {
            width: 100%;
            height: 1px;
            border: none;
            background: #a5a5a5;
            margin: 20px 0 15px;
        }

        /* VISI DAN MISI */

        .vision-mission h2 {
            font-size: 24px;
            font-weight: 600;
            color: #111;
            margin-bottom: 15px;
        }

        .vision-mission h3 {
            font-size: 17px;
            font-weight: 600;
            color: #24100f;
            margin-bottom: 5px;
        }

        .vision-mission p {
            font-size: 13px;
            line-height: 1.8;
            text-align: justify;
        }

        .vision {
            margin-bottom: 15px;
        }

        .mission ul {
            padding-left: 20px;
        }

        .mission li {
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 5px;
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

            .header-title svg {
                width: 45px;
                height: 45px;
            }

            .header p {
                font-size: 12px;
            }

            .sidebar {
                padding-top: 15px;
            }

            .menu-link {
                padding-top: 7px;
                padding-bottom: 7px;
            }

            .main-content {
                padding: 15px 20px;
            }

            .about-section h2 {
                font-size: 25px;
            }

            .description {
                font-size: 12px;
                line-height: 1.7;
            }

            .divider {
                margin: 15px 0 10px;
            }

            .vision-mission h2 {
                font-size: 21px;
                margin-bottom: 10px;
            }

            .vision-mission p,
            .mission li {
                font-size: 12px;
                line-height: 1.7;
            }

            .vision {
                margin-bottom: 10px;
            }
        }

        /* RESPONSIVE TABLET */

        @media (max-width: 1050px) {

            .dashboard {
                grid-template-columns: 220px minmax(0, 1fr);
            }

            .header-title h1 {
                font-size: 30px;
            }

            .main-content {
                padding: 18px;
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

            .header {
                padding: 20px;
            }

            .header-title h1 {
                font-size: 25px;
            }

            .header-title svg {
                width: 30px;
                height: 30px;
            }

            .header p {
                font-size: 12px;
            }

            .main-content {
                padding: 18px;
                overflow: visible;
            }

            .about-section h2 {
                font-size: 23px;
            }

            .subtitle {
                font-size: 12px;
            }

            .description {
                font-size: 12px;
            }

            .vision-mission h2 {
                font-size: 21px;
            }

            .vision-mission p,
            .mission li {
                font-size: 12px;
            }

            .about-link {
                margin-top: 20px;
            }
        }
        /* MANIFESTO */
        .main-content {
            display: flex;
            flex-direction: column;
        }
        .manifesto-section h2 {
            margin-bottom: 20px;
        }
        .manifesto-section .description {
            text-align: justify;
            padding: 0 12px;
        }
        .manifesto-section .description p {
            margin-bottom: 14px;
        }
        .manifesto-social {
            margin-top: auto;
            padding: 22px 12px 0;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
            color: #111;
        }
        .manifesto-social span {
            display: flex;
            align-items: center;
            gap: 5px;
            overflow-wrap: anywhere;
        }
        .manifesto-social svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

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

            <div class="header-title">

                <h1>Tentang</h1>

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.5"
                     stroke-linejoin="round">

                    <path d="M12 5C8 2 4 3 1 4v17c4-2 8-2 11 0"/>

                    <path d="M12 5c4-3 8-2 11-1v17c-4-2-8-2-11 0"/>

                    <path d="M12 5v16"/>

                </svg>

            </div>

            <p>
                Selamat datang di DAMRY! Jelajahi koleksi buku dan
                pantau aktivitas membacamu di sini.
            </p>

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

                {{-- SUBMENU ACCOUNT --}}
                <div class="submenu" id="accountMenu">

                    @guest
                        <a href="{{ route('register') }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                <circle cx="9" cy="6" r="4"/>
                                <path d="M2 21v-3a7 7 0 0 1 14 0v3M19 8v8M15 12h8"/>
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
               class="about-link active"
               aria-current="page">

                <img src="{{ asset('images/logo.png') }}"
                     alt="Logo DAM">

                <span>Tentang kami</span>

            </a>

        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="main-content">

            <section class="about-section manifesto-section">
                <h2>Manifesto Direct Action Movement</h2>
                <div class="description">
                    <p>Kita hidup di negara yang tahu cara menulis undang-undang tentang keadilan, tapi tidak tahu cara menjalankannya. Setiap tahun anggaran dipangkas dari sektor yang paling dibutuhkan pendidikan dan kesehatan. sementara pos-pos kekuasaan tumbuh tidak terganggu. Bukan karena negara tidak mampu. Tapi karena negara memilih. Dan pilihan itu, sadar atau tidak, adalah pernyataan perang yang halus terhadap mereka yang tidak punya akses, tidak punya suara, dan tidak punya waktu untuk berdemo karena besok harus tetap mencari makan. Kami melihat ini bukan sebagai kegagalan teknis yang bisa diperbaiki dengan kebijakan baru melainkan sebagai watak struktural dari sistem yang memang tidak dirancang untuk semua orang.</p>
                    <p>Kami percaya bahwa perubahan tidak datang dari lobi, tidak datang dari petisi, dan tidak datang dari menunggu pemimpin yang tepat. Perubahan datang dari tindakan langsung, dari orang-orang biasa yang memutuskan untuk mengisi kekosongan yang ditinggalkan negara, bukan dengan amarah semata, tapi dengan kerja nyata. Mengajar di trotoar adalah tindakan politik. Membagi makanan di taman kota adalah tindakan politik. Duduk melingkar dan berdiskusi tentang nasib bersama adalah tindakan politik. Kami tidak meminjam legitimasi dari partai manapun, tidak tunduk pada agenda elektoral siapapun. Legitimasi kami satu-satunya adalah kehadiran kami di tengah rakyat, setiap minggu, tanpa henti.</p>
                    <p>Maka inilah komitmen kami: hadir. Bukan hadir sebagai penonton sejarah, tapi sebagai pelakunya. Kami akan terus membuka Sekolah Jalanan selama masih ada yang tidak terjangkau pendidikan formal. Kami akan terus menjalankan Operasi Perut Lapar selama masih ada yang tidur dengan perut kosong di kota yang mengklaim dirinya maju. Kami tidak menjanjikan revolusi dalam semalam. Kami menjanjikan sesuatu yang lebih keras dari itu, konsistensi. Karena sistem yang menindas bertahan bukan karena ia kuat, tapi karena perlawanan terhadapnya mudah lelah. Kami memilih untuk tidak lelah.</p>
                </div>
            </section>
            <footer class="manifesto-social" aria-label="Media sosial">
                <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M18 8c-1-5-10-6-13 0-3 6 0 13 7 13 6 0 9-5 6-9-2-3-9-3-9 1 0 4 7 4 7-2 0-5-5-6-8-3"/></svg>@Directactionmovmet</span>
                <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.8" fill="currentColor"/></svg>@GerakanAksiLangsung</span>
            </footer>

        </main>

    </div>

    <script>

        // MEMBUKA SIDEBAR PADA HP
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

    </script>

</body>
</html>