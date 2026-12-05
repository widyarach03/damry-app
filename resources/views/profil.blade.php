<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Direct Action Movement</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        :root {
            --maroon: #24100f;
            --maroon-soft: #38201e;
            --red: #ed071b;
            --page: #ffffff;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #fff;
        }

        body {
            height: 100dvh;
        }

        .viewport {
            width: 100%;
            height: 100dvh;
            padding: 10px;
            overflow: hidden;
        }

        .dashboard {
            width: 100%;
            height: calc(100dvh - 20px);
            padding: 10px;
            border: 3px solid #1689d4;
            display: grid;
            grid-template-columns: minmax(225px, 300px) minmax(0, 1fr);
            gap: 10px;
            background: var(--page);
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            min-width: 0;
            min-height: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .brand {
            min-height: 115px;
            flex-shrink: 0;
            padding: 14px;
            background: var(--maroon);
            border-radius: 21px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
        }

        .brand img {
            width: 52px;
            height: 52px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .brand-text {
            min-width: 0;
        }

        .brand-name {
            color: #fff;
            font-size: clamp(25px, 2.2vw, 34px);
            font-weight: 700;
            letter-spacing: -1px;
            white-space: nowrap;
        }

        .brand-name span {
            color: #ed1020;
        }

        .brand-text p {
            color: #d3c7c7;
            font-size: 12px;
            margin-top: 3px;
            white-space: nowrap;
        }

        .hamburger-button {
            display: none;
            width: 42px;
            height: 40px;
            margin-left: auto;
            padding: 8px;
            border: 1px solid rgba(255,255,255,.4);
            border-radius: 9px;
            background: transparent;
            cursor: pointer;
            flex-direction: column;
            justify-content: center;
            gap: 5px;
            flex-shrink: 0;
        }

        .hamburger-button span {
            display: block;
            width: 100%;
            height: 2px;
            background: white;
            border-radius: 2px;
        }

        .sidebar-menu {
            flex: 1;
            min-height: 0;
            padding: 30px 22px 20px;
            background: var(--maroon-soft);
            border-radius: 21px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .menu-link,
        .account-toggle {
            width: 100%;
            min-height: 46px;
            padding: 7px 10px;
            display: flex;
            align-items: center;
            gap: 13px;
            color: white;
            text-decoration: none;
            font-size: clamp(16px, 1.35vw, 21px);
            border: 0;
            border-radius: 11px;
            background: transparent;
            text-align: left;
            cursor: pointer;
            transition: background .2s, color .2s;
        }

        .menu-link:hover,
        .account-toggle:hover,
        .menu-link.active {
            background: var(--red);
            color: white;
        }

        .menu-link svg,
        .account-toggle .user-icon {
            width: 30px;
            height: 30px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .account-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .account-toggle .arrow {
            width: 15px;
            height: 15px;
            margin-left: auto;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            transition: transform .2s;
        }

        .account-menu.open .arrow {
            transform: rotate(180deg);
        }

        .account-submenu {
            display: none;
            padding: 0 0 4px 31px;
            flex-direction: column;
            gap: 9px;
        }

        .account-menu.open .account-submenu {
            display: flex;
        }

        .account-submenu a {
            min-height: 35px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            text-decoration: none;
            font-size: clamp(14px, 1.15vw, 18px);
        }

        .account-submenu a:hover {
            color: #ffb7bd;
        }

        .account-submenu svg {
            width: 23px;
            height: 23px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.5;
            flex-shrink: 0;
        }

        .about-link {
            margin-top: auto;
            min-height: 42px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #c9bdbd;
            text-decoration: none;
            font-size: clamp(15px, 1.25vw, 20px);
        }

        .about-link svg {
            width: 31px;
            height: 31px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
            flex-shrink: 0;
        }

        /* KONTEN UTAMA */
        .main {
            min-width: 0;
            min-height: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
            overflow: hidden;
        }

        .header {
            flex: 0 0 115px;
            min-height: 0;
            padding: 14px 28px;
            border-radius: 21px;
            background: var(--maroon);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .header h1 {
            font-size: clamp(30px, 2.8vw, 43px);
            line-height: 1.1;
        }

        .header-title svg {
            width: 49px;
            height: 49px;
            fill: none;
            stroke: white;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .header p {
            margin-top: 5px;
            color: #e5dddd;
            font-size: clamp(13px, 1.2vw, 19px);
            line-height: 1.35;
        }

        .content {
            flex: 1;
            min-width: 0;
            min-height: 0;
            padding: 14px 22px 10px;
            border-radius: 21px;
            background: #fff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* SEARCH */
        .search-box {
            width: 100%;
            height: 43px;
            min-height: 43px;
            flex-shrink: 0;
            margin-bottom: 12px;
            padding: 0 14px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #d5d5d5;
            border: 1px solid #b5b5b5;
            border-radius: 30px;
        }

        .search-box svg {
            width: 23px;
            height: 23px;
            fill: none;
            stroke: #222;
            stroke-width: 2;
            stroke-linecap: round;
            flex-shrink: 0;
        }

        .search-box input {
            width: 100%;
            min-width: 0;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: #222;
            font-size: clamp(14px, 1.2vw, 19px);
        }

        .search-box input::placeholder {
            color: #fff;
        }

        /* KOTAK DAFTAR BUKU - TETAP BISA DI-SCROLL */
        .book-grid {
            flex: 1;
            min-height: 0;
            width: 100%;
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            grid-auto-rows: max-content;
            column-gap: clamp(12px, 2vw, 25px);
            row-gap: 20px;
            align-content: start;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0 8px 15px 3px;
            scrollbar-width: thin;
            scrollbar-color: #a52a2a #eeeeee;
        }

        .book-grid::-webkit-scrollbar {
            width: 8px;
        }

        .book-grid::-webkit-scrollbar-track {
            background: #eeeeee;
            border-radius: 10px;
        }

        .book-grid::-webkit-scrollbar-thumb {
            background: #a52a2a;
            border-radius: 10px;
        }

        .book-grid::-webkit-scrollbar-thumb:hover {
            background: #ed071b;
        }

        .book-card {
            min-width: 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
        }

        .book-cover {
            width: min(100%, 125px);
            aspect-ratio: 3 / 5;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 2px;
            background: linear-gradient(145deg, #a61d23, #24100f);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-align: center;
            padding: 5px;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
        }

        .cover-fallback {
            display: none;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            line-height: 1.3;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .book-title {
            width: 100%;
            min-height: 34px;
            color: #24100f;
            font-size: clamp(11px, 1vw, 15px);
            line-height: 1.25;
            font-weight: 600;
            text-align: center;
            overflow-wrap: anywhere;
        }

        /* TOMBOL LIHAT */
        .view-button {
            width: min(100%, 102px);
            min-height: 36px;
            flex-shrink: 0;
            padding: 5px 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 25px;
            background: var(--red);
            color: #fff;
            text-decoration: none;
            font-size: clamp(14px, 1.2vw, 18px);
            box-shadow: 0 2px 3px rgba(0,0,0,.22);
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .view-button:hover {
            background: #c90016;
            transform: translateY(-1px);
        }

        .empty-message {
            display: none;
            grid-column: 1 / -1;
            padding: 22px;
            color: #555;
            text-align: center;
        }

        /* POP-UP DETAIL BUKU */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(0, 0, 0, .55);
        }

        .modal-overlay.show {
            display: flex;
        }

        .book-modal {
            position: relative;
            width: min(100%, 650px);
            max-height: 85vh;
            overflow-y: auto;
            display: flex;
            align-items: flex-start;
            gap: 18px;
            padding: 30px 22px;
            background: #f8f8f8;
            border: 1px solid #bdbdbd;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,.3);
            animation: modalShow .2s ease;
        }

        @keyframes modalShow {
            from {
                opacity: 0;
                transform: translateY(12px) scale(.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-close {
            position: absolute;
            top: 10px;
            right: 13px;
            width: 28px;
            height: 28px;
            border: none;
            background: transparent;
            color: #222;
            font-size: 25px;
            line-height: 1;
            cursor: pointer;
        }

        .modal-close:hover {
            color: var(--red);
        }

        .modal-cover {
            width: 145px;
            min-width: 145px;
            aspect-ratio: 3 / 5;
            overflow: hidden;
            border-radius: 9px;
            background: linear-gradient(145deg, #a61d23, #24100f);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding: 8px;
        }

        .modal-cover img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .modal-cover .cover-fallback {
            font-size: 14px;
        }

        .modal-details {
            min-width: 0;
            flex: 1;
            padding: 0 8px 0 0;
            color: #222;
            font-size: 14px;
            line-height: 1.55;
        }

        .modal-details h2 {
            margin: 0 0 8px;
            padding-right: 15px;
            color: #24100f;
            font-size: 19px;
            line-height: 1.3;
        }

        .modal-details p {
            margin-bottom: 4px;
        }

        .modal-details strong {
            color: #111;
        }

        .modal-synopsis {
            margin-top: 9px;
            text-align: justify;
        }

        /* TABLET */
        @media (max-width: 1000px) and (min-width: 651px) {
            .dashboard {
                grid-template-columns: 205px minmax(0, 1fr);
                padding: 7px;
            }

            .sidebar-menu {
                padding: 25px 13px 18px;
            }

            .menu-link,
            .account-toggle {
                gap: 9px;
                font-size: 15px;
            }

            .menu-link svg,
            .account-toggle .user-icon {
                width: 26px;
                height: 26px;
            }

            .account-submenu {
                padding-left: 24px;
            }

            .account-submenu a {
                font-size: 14px;
            }

            .header {
                flex-basis: 100px;
                padding: 12px 18px;
            }

            .content {
                padding: 12px 13px 8px;
            }

            .book-grid {
                column-gap: 12px;
                row-gap: 16px;
            }

            .book-cover {
                width: min(100%, 100px);
            }

            .view-button {
                width: min(100%, 85px);
                min-height: 32px;
                font-size: 14px;
            }
        }

        /* HP DAN LAYAR KECIL */
        @media (max-width: 650px) {
            .viewport {
                height: 100dvh;
                padding: 5px;
            }

            .dashboard {
                height: calc(100dvh - 10px);
                min-height: 0;
                display: flex;
                flex-direction: column;
                gap: 7px;
                padding: 5px;
                border-width: 2px;
            }

            .sidebar {
                position: relative;
                z-index: 10;
                flex: 0 0 58px;
                min-height: 0;
                gap: 0;
            }

            .brand {
                min-height: 58px;
                height: 58px;
                padding: 7px 11px;
                justify-content: flex-start;
                border-radius: 13px;
                gap: 9px;
            }

            .brand img {
                width: 37px;
                height: 37px;
            }

            .brand-name {
                font-size: 23px;
            }

            .brand-text p {
                display: none;
            }

            .hamburger-button {
                display: flex;
            }

            .sidebar-menu {
                display: none;
                position: absolute;
                top: 65px;
                right: 0;
                width: min(270px, calc(100vw - 30px));
                min-height: 0;
                max-height: calc(100dvh - 90px);
                overflow-y: auto;
                padding: 15px;
                border-radius: 13px;
                box-shadow: 0 8px 22px rgba(0,0,0,.28);
            }

            .sidebar.mobile-open .sidebar-menu {
                display: flex;
            }

            .menu-list {
                gap: 7px;
            }

            .menu-link,
            .account-toggle {
                min-height: 41px;
                font-size: 14px;
            }

            .menu-link svg,
            .account-toggle .user-icon {
                width: 23px;
                height: 23px;
            }

            .account-submenu {
                padding-left: 28px;
                gap: 5px;
            }

            .account-submenu a {
                min-height: 32px;
                font-size: 13px;
            }

            .account-submenu svg {
                width: 20px;
                height: 20px;
            }

            .about-link {
                margin-top: 8px;
                min-height: 38px;
                font-size: 13px;
            }

            .about-link svg {
                width: 23px;
                height: 23px;
            }

            .main {
                flex: 1;
                min-height: 0;
                gap: 7px;
            }

            .header {
                flex: 0 0 78px;
                min-height: 0;
                padding: 10px 13px;
                border-radius: 13px;
            }

            .header h1 {
                font-size: 26px;
            }

            .header-title {
                gap: 8px;
            }

            .header-title svg {
                width: 31px;
                height: 31px;
            }

            .header p {
                font-size: 11px;
            }

            .content {
                flex: 1;
                min-height: 0;
                padding: 9px 7px;
                border-radius: 13px;
                overflow: hidden;
            }

            .search-box {
                height: 34px;
                min-height: 34px;
                margin-bottom: 8px;
                padding: 0 10px;
                gap: 8px;
            }

            .search-box svg {
                width: 19px;
                height: 19px;
            }

            .search-box input {
                font-size: 12px;
            }

            /* SCROLL BUKU DI HP TETAP AKTIF */
            .book-grid {
                flex: 1;
                min-height: 0;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                grid-auto-rows: max-content;
                column-gap: 7px;
                row-gap: 15px;
                overflow-y: auto;
                overflow-x: hidden;
                padding: 0 5px 12px 0;
            }

            .book-card {
                gap: 5px;
            }

            .book-cover {
                width: min(100%, 92px);
            }

            .book-title {
                min-height: 29px;
                font-size: 11px;
            }

            .view-button {
                width: min(100%, 75px);
                min-height: 29px;
                padding: 3px 5px;
                font-size: 12px;
            }

            /* POP-UP DI HP */
            .modal-overlay {
                padding: 12px;
            }

            .book-modal {
                max-height: 88vh;
                gap: 12px;
                padding: 35px 14px 18px;
                border-radius: 12px;
            }

            .modal-cover {
                width: 105px;
                min-width: 105px;
            }

            .modal-details {
                font-size: 12px;
                line-height: 1.45;
            }

            .modal-details h2 {
                font-size: 16px;
            }
        }

        @media (max-width: 370px) {
            .brand-name {
                font-size: 21px;
            }

            .book-grid {
                column-gap: 5px;
            }

            .book-cover {
                width: min(100%, 78px);
            }

            .book-title {
                font-size: 10px;
            }

            .view-button {
                width: min(100%, 68px);
                font-size: 11px;
            }

            .book-modal {
                flex-direction: column;
                align-items: center;
            }

            .modal-cover {
                width: 110px;
                min-width: 110px;
            }

            .modal-details {
                width: 100%;
            }
        }

        /* LAYAR PENDEK */
        @media (min-width: 651px) and (max-height: 650px) {
            .brand,
            .header {
                min-height: 85px;
                flex-basis: 85px;
            }

            .sidebar-menu {
                padding-top: 15px;
            }

            .menu-list {
                gap: 7px;
            }

            .menu-link,
            .account-toggle {
                min-height: 38px;
            }

            .book-cover {
                width: min(100%, 100px);
            }

            .content {
                padding-top: 8px;
            }

            .search-box {
                height: 35px;
                min-height: 35px;
            }
        }
    
        /* TAMPILAN PINJAMAN */
        .account-submenu a { padding: 5px 10px; border-radius: 12px; }
        .account-submenu a.active { background: var(--red); color: white; }
        .book-grid { display: flex; flex-direction: column; gap: 0; }
        .book-card { flex: 0 0 auto; flex-direction: row; align-items: center; gap: clamp(18px, 4vw, 55px); padding: 18px 20px; border-bottom: 1px solid #999; }
        .book-cover { width: clamp(100px, 12vw, 150px); aspect-ratio: 2 / 3; padding: 0; }
        .loan-info { flex: 1; min-width: 0; color: #222; }
        .loan-info h3 { font-size: clamp(17px, 1.6vw, 24px); font-weight: 500; margin-bottom: 8px; }
        .loan-info p { font-size: clamp(13px, 1.15vw, 17px); line-height: 1.5; }
        .loan-location { margin-top: 14px; }
        .loan-actions { display: flex; justify-content: space-between; gap: 10px; margin-top: 22px; flex-wrap: wrap; }
        .loan-actions .view-button { width: auto; min-width: 135px; padding: 7px 20px; }
        .loan-actions button:disabled { background: #888; cursor: default; }
        @media (max-width: 650px) {
            .book-card { gap: 12px; padding: 14px 5px; }
            .book-cover { width: 85px; }
            .loan-info h3 { font-size: 15px; }
            .loan-info p { font-size: 12px; }
            .loan-location { margin-top: 8px; }
            .loan-actions { margin-top: 10px; gap: 6px; }
            .loan-actions .view-button { min-width: 65px; padding: 5px 10px; font-size: 12px; }
        }
        .loan-status { display: inline-block; padding: 3px 9px; border-radius: 8px; font-weight: 600; font-size: 12px; }
        .loan-status.pending { background: #fff1cc; color: #805500; }
        .loan-status.approved { background: #e1f4e7; color: #176534; }
        .loan-status.borrowed { background: #e3efff; color: #174a86; }
        .loan-actions .view-button { max-width: 100%; white-space: normal; }
    
        /* Layout diselaraskan dengan Katalog */
        * { font-family: 'Poppins', sans-serif; }
        .viewport { padding: 12px; }
        .dashboard { height: calc(100dvh - 24px); padding: 0; border: 0; gap: 10px; grid-template-columns: 250px minmax(0, 1fr); }
        .sidebar, .main { gap: 10px; }
        .brand, .header { height: 125px; min-height: 125px; flex: 0 0 125px; border-radius: 15px; }
        .brand { padding: 20px; gap: 10px; }
        .brand img { width: 55px; height: 55px; }
        .brand-name { font-size: 27px; line-height: 1; letter-spacing: normal; }
        .brand-name span { color: var(--red); }
        .brand-text p { color: #b6aaaa; font-size: 9px; margin-top: 5px; }
        .sidebar-menu { background: var(--maroon); padding: 28px 16px 15px; border-radius: 15px; overflow-y: auto; }
        .menu-list { gap: 7px; }
        .menu-link, .account-toggle { min-height: 0; padding: 9px 20px; font-size: 17px; gap: 12px; border-radius: 12px; }
        .menu-link svg, .account-toggle .user-icon { width: 25px; height: 25px; }
        .account-menu { gap: 7px; }
        .account-submenu { padding: 0 0 0 25px; gap: 0; }
        .account-submenu a { min-height: 0; font-size: 15px; padding: 7px 12px; border-radius: 12px; }
        .account-submenu a::before { content: '›'; }
        .account-submenu a:hover { background: var(--red); color: white; }
        .account-submenu svg { width: 19px; height: 19px; }
        .about-link { font-size: 15px; padding-top: 20px; gap: 9px; color: #d0c5c5; }
        .about-link img { width: 35px; height: 35px; object-fit: contain; }
        .about-link span { text-decoration: underline; }
        .header { padding: 20px; }
        .header h1 { font-size: 30px; font-weight: 700; line-height: 1.2; }
        .header-title { gap: 12px; }
        .header-title svg { width: 45px; height: 45px; flex-shrink: 0; }
        .header p { font-size: 12px; color: #b6aaaa; }
        .content { padding: 10px 15px; border-radius: 12px; }
        .search-box { height: 35px; min-height: 35px; margin-bottom: 12px; background: #c3bfbf; border-color: #999; }
        .search-box input { font-size: 13px; }
        .search-box input::placeholder { color: #555; }
        .search-box svg { width: 18px; height: 18px; }
        .view-button { font-size: 13px; min-height: 32px; }
        @media (max-height: 750px) and (min-width: 769px) {
            .brand, .header { height: 95px; min-height: 95px; flex-basis: 95px; }
            .sidebar-menu { padding-top: 15px; }
            .menu-link, .account-toggle { padding-top: 7px; padding-bottom: 7px; }
        }
        @media (max-width: 1050px) {
            .dashboard { grid-template-columns: 220px minmax(0, 1fr); }
        }
        @media (max-width: 768px) {
            html, body, .viewport { height: auto; overflow: auto; }
            .dashboard { display: flex; flex-direction: column; height: auto; min-height: calc(100dvh - 24px); overflow: visible; }
            .sidebar, .main { height: auto; flex: none; gap: 10px; overflow: visible; }
            .brand { height: auto; min-height: 95px; flex: none; justify-content: flex-start; }
            .brand-text p { display: block; }
            .hamburger-button { display: flex; }
            .sidebar-menu { display: none; position: static; width: 100%; max-height: none; box-shadow: none; }
            .sidebar.mobile-open .sidebar-menu { display: flex; }
            .header { height: auto; min-height: 95px; flex: none; }
            .header h1 { font-size: 25px; }
            .content { overflow: visible; }
        }
    
        .book-grid { scrollbar-color: #888 #eee; }
        .book-grid::-webkit-scrollbar-thumb { background: #888; }
        @media (max-width: 768px) { .book-grid { overflow: visible; } .loan-actions { justify-content: flex-start; } }
    
        /* KONTEN PROFIL */


        .main-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px 20px 25px;
            min-width: 0;
        }

        .profile-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
        }

        /* FOTO PROFIL */

        .profile-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: #e8dddd;
            color: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 12px;
        }

        .profile-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-photo svg {
            width: 85px;
            height: 85px;
        }

        /* INFORMASI AKUN */

        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-bottom: 15px;
            max-width: 100%;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #111;
            overflow-wrap: anywhere;
        }

        .info-item svg {
            width: 23px;
            height: 23px;
            flex-shrink: 0;
        }

        /* TOMBOL */

        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 145px;
            height: 43px;
            border: none;
            border-radius: 30px;
            background: var(--red);
            color: white;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 3px 2px rgba(0, 0, 0, 0.2);
            transition: 0.2s;
        }

        .action-btn:hover {
            background: #c90012;
            transform: translateY(-2px);
        }

        /* STATISTIK BUKU */

        .statistics {
            width: 100%;
            max-width: 500px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 35px;
            margin-top: 30px;
            margin-bottom: 22px;
        }

        .stat-card {
            min-height: 165px;
            background: var(--red);
            color: white;
            border-radius: 15px;
            padding: 15px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 3px 3px rgba(0, 0, 0, 0.2);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            background: #d90014;
        }

        .stat-card svg {
            width: 38px;
            height: 38px;
            margin-bottom: 5px;
        }

        .stat-number {
            font-size: 42px;
            font-weight: 600;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 13px;
            font-weight: 500;
            line-height: 1.3;
            margin-top: auto;
            padding-top: 12px;
        }

        /* LOGOUT */

        .logout-form {
            display: flex;
            justify-content: center;
            width: 100%;
        }

        .success-message {
            color: #166534;
            background: #f0fdf4;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 10px;
            text-align: center;
        }

        
        :root { --dark: #24100f; }
        .main-content { flex: 1; min-height: 0; overflow-y: auto; justify-content: safe center; }
        .profile-section, .statistics, .logout-form, .success-message { flex-shrink: 0; }
        @media (max-width: 1000px) { .statistics { gap: 20px; } }
        @media (max-width: 768px) {
            .main-content { padding: 20px 10px; overflow: visible; }
            .profile-photo {
                width: 125px;
                height: 125px;
            }

            .statistics {
                max-width: 420px;
                gap: 12px;
            }

            .stat-card {
                min-height: 135px;
                padding: 12px;
            }

            .stat-card svg {
                width: 30px;
                height: 30px;
            }

            .stat-number {
                font-size: 32px;
            }

            .stat-label {
                font-size: 10px;
            }

            .info-item {
                font-size: 12px;
            }
        }

        @media (min-width: 769px) {
            .main-content { padding: 8px 20px; }
            .profile-photo {
                width: clamp(65px, 17vh, 130px);
                height: clamp(65px, 17vh, 130px);
                margin-bottom: 8px;
            }

            .profile-photo svg { width: 58%; height: 58%; }
            .profile-info { gap: 6px; margin-bottom: 10px; }
            .statistics {
                max-width: 460px;
                gap: 30px;
                margin-top: clamp(8px, 2.5vh, 20px);
                margin-bottom: clamp(8px, 2vh, 15px);
            }
            .stat-card {
                min-height: clamp(90px, 18vh, 140px);
                padding: 10px;
            }
            .stat-number { font-size: clamp(24px, 4.5vh, 36px); }
            .stat-card svg { width: 30px; height: 30px; }
            .stat-label { padding-top: 4px; }
            .action-btn { height: 38px; }
        }

        @media (min-width: 769px) and (max-height: 600px) {
            .info-item { font-size: 12px; }
            .info-item svg { width: 18px; height: 18px; }
            .action-btn { height: 30px; }
            .stat-label { font-size: 11px; }
        }

        /* Popup daftar statistik profil */
        .stat-card { cursor: pointer; }
        .stat-card:focus-visible { outline: 3px solid #24100f; outline-offset: 3px; }
        .profile-stat-dialog { position: fixed; inset: 0; margin: auto; width: min(650px, calc(100% - 28px)); max-height: 85dvh; border: 0; border-radius: 15px; padding: 22px; background: #f8f8f8; color: #24100f; box-shadow: 0 8px 30px #0004; overflow: auto; }
        .profile-stat-dialog::backdrop { background: rgba(0,0,0,.55); }
        .profile-stat-dialog h2 { font-size: 20px; padding-right: 35px; margin-bottom: 16px; }
        .profile-stat-close { position: absolute; right: 12px; top: 10px; border: 0; background: transparent; color: var(--red); font-size: 28px; cursor: pointer; }
        .profile-stat-row { display: flex; align-items: center; gap: 15px; padding: 12px 0; border-bottom: 1px solid #ddd; }
        .profile-stat-row img { width: 65px; height: 95px; object-fit: contain; border-radius: 5px; background: #eee; flex-shrink: 0; }
        .profile-stat-row h3 { font-size: 15px; overflow-wrap: anywhere; }
        .profile-stat-row p, .profile-stat-empty { font-size: 13px; color: #555; }
    </style>
</head>
<body>
<div class="viewport">
    <div class="dashboard">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo DAMRY">

                <div class="brand-text">
                    <div class="brand-name">DAM<span>RY</span></div>
                    <p>Direct Action Movement</p>
                </div>

                <button type="button"
                        class="hamburger-button"
                        id="hamburgerButton"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        onclick="toggleSidebarMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            <div class="sidebar-menu">

                <nav class="menu-list">

                    <a href="{{ url('/berandas') }}" class="menu-link">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 10.5L12 3l9 7.5"/>
                            <path d="M5 9.5V21h14V9.5"/>
                            <path d="M9 21v-7h6v7"/>
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <a href="{{ url('/katalog') }}" class="menu-link">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 5C9 2 4 2 2 3v17c3-1 7-1 10 2"/>
                            <path d="M12 5c3-3 8-3 10-2v17c-3-1-7-1-10 2"/>
                            <path d="M12 5v17"/>
                        </svg>
                        <span>Katalog</span>
                    </a>

                    <div class="account-menu open" id="accountMenu">

                        <div class="account-submenu">

                            <a href="{{ url('/pinjaman') }}">
                                <svg viewBox="0 0 24 24">
                                    <path d="M5 3h14v18H5z"/>
                                    <path d="M9 3v8l3-2 3 2V3"/>
                                </svg>
                                <span>Pinjaman</span>
                            </a>

                            <a href="{{ url('/riwayat') }}">
                                <svg viewBox="0 0 24 24">
                                    <path d="M3 12a9 9 0 1 0 3-6.7"/>
                                    <path d="M3 4v5h5"/>
                                    <path d="M12 7v5l3 2"/>
                                </svg>
                                <span>Riwayat</span>
                            </a>

                            <a href="{{ url('/profil') }}" class="active">
                                <svg viewBox="0 0 24 24">
                                    <circle cx="12" cy="7" r="4"/>
                                    <path d="M4 21c0-5 3-8 8-8s8 3 8 8"/>
                                </svg>
                                <span>Profil</span>
                            </a>

                        </div>
                    </div>

                </nav>

                <a href="{{ url('/tentang-kami') }}" class="about-link">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo DAMRY">
                    <span>Tentang kami</span>
                </a>

            </div>
        </aside>

        <!-- KONTEN BERANDA USER -->
        <main class="main">

            <header class="header">

        <div class="header-title">

            <h1>Profil Saya</h1>

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7">

                <circle cx="12" cy="6" r="4"/>
                <path d="M5 15c0-3 14-3 14 0v3c0 5-14 5-14 0z"/>

            </svg>

        </div>

        <p>
            Selamat datang, {{ Auth::user()->name }}!
            Kelola informasi akun dan pantau riwayat
            peminjaman bukumu dengan mudah di sini.
        </p>

    </header>
<section class="main-content">



        <div class="profile-section">

            {{-- FOTO PROFIL --}}
            <div class="profile-photo">

                @if (Auth::user()->profile_photo)
                    <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}"
                         alt="Foto profil">
                @else
                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.3">

                    <circle cx="12" cy="7" r="4"/>
                    <path d="M4 22v-3a8 8 0 0 1 16 0v3"/>

                </svg>
                @endif

            </div>

            {{-- INFORMASI AKUN --}}
            <div class="profile-info">

                {{-- EMAIL --}}
                <div class="info-item">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <rect x="2" y="4"
                              width="20" height="16"
                              rx="2"/>

                        <path d="M2 6l10 7 10-7"/>

                    </svg>

                    <span>{{ Auth::user()->email }}</span>

                </div>

                {{-- NOMOR HP --}}
                <div class="info-item">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">

                        <rect x="6" y="2"
                              width="12" height="20"
                              rx="2"/>

                        <path d="M10 18h4"/>

                    </svg>

                    <span>
                        {{ Auth::user()->phone ?? 'Nomor HP belum tersedia' }}
                    </span>

                </div>

            </div>

            {{-- EDIT PROFIL --}}
            <a href="{{ route('profil.edit') }}" class="action-btn">
                Edit Profil
            </a>

        </div>

        {{-- STATISTIK BUKU --}}
        <div class="statistics">

            {{-- FAVORIT --}}
            <div class="stat-card" role="button" tabindex="0" aria-haspopup="dialog" aria-controls="profile-stat-favorit" onclick="openProfileStat('favorit')" onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openProfileStat('favorit'); }">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6"
                     stroke-linejoin="round">

                    <path d="M12 5C8 2 4 3 1 4v17c4-2 8-2 11 0"/>
                    <path d="M12 5c4-3 8-2 11-1v17c-4-2-8-2-11 0"/>
                    <path d="M12 5v16"/>

                </svg>

                <div class="stat-number">{{ $favoriteCount ?? '—' }}</div>

                <div class="stat-label">
                    Favorit
                </div>

            </div>

            {{-- BUKU DIKEMBALIKAN --}}
            <div class="stat-card" role="button" tabindex="0" aria-haspopup="dialog" aria-controls="profile-stat-returned" onclick="openProfileStat('returned')" onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openProfileStat('returned'); }">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6"
                     stroke-linejoin="round">

                    <path d="M12 5C8 2 4 3 1 4v17c4-2 8-2 11 0"/>
                    <path d="M12 5c4-3 8-2 11-1v17c-4-2-8-2-11 0"/>
                    <path d="M12 5v16"/>

                </svg>

                <div class="stat-number">{{ $returnedCount ?? '—' }}</div>

                <div class="stat-label">
                    Buku dikembalikan
                </div>

            </div>

            {{-- BUKU DIPINJAM --}}
            <div class="stat-card" role="button" tabindex="0" aria-haspopup="dialog" aria-controls="profile-stat-borrowed" onclick="openProfileStat('borrowed')" onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openProfileStat('borrowed'); }">

                <svg viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.6"
                     stroke-linejoin="round">

                    <path d="M12 5C8 2 4 3 1 4v17c4-2 8-2 11 0"/>
                    <path d="M12 5c4-3 8-2 11-1v17c-4-2-8-2-11 0"/>
                    <path d="M12 5v16"/>

                </svg>

                <div class="stat-number">{{ $borrowedCount ?? '—' }}</div>

                <div class="stat-label">
                    Buku dipinjam
                </div>

            </div>

        </div>

        {{-- LOGOUT --}}
        <form method="POST"
              action="{{ route('logout') }}"
              class="logout-form"
              onsubmit="confirmLogout(event)">

            @csrf

            <button type="submit" class="action-btn">

                Log Out

            </button>

        </form>

    </section>
</main>
</div>
</div>
<script>

    // MENU SIDEBAR HP
    function toggleSidebarMenu() {
        const sidebar = document.querySelector('.sidebar');
        const button = document.getElementById('hamburgerButton');

        sidebar.classList.toggle('mobile-open');

        button.setAttribute(
            'aria-expanded',
            sidebar.classList.contains('mobile-open') ? 'true' : 'false'
        );
    }

    // MENU ACCOUNT
    function toggleAccount() {
        document.getElementById('accountMenu').classList.toggle('open');
    }

    // KONFIRMASI LOGOUT
    async function confirmLogout(event) {
        event.preventDefault();
        const form = event.currentTarget;
        const confirmed = await DAMRY.confirm({
            title: 'Konfirmasi Logout',
            message: 'Apakah kamu yakin ingin keluar dari akun?',
            confirmText: 'Ya, Keluar'
        });
        if (confirmed) HTMLFormElement.prototype.submit.call(form);
    }

</script>


@php
    $profileMemberId = auth('web')->id();
    $profileStatLists = [
        'favorit' => ['Favorit', \App\Models\Favorite::where('id_anggota', $profileMemberId)->with('book')->get(), 'Belum ada buku favorit.'],
        'returned' => ['Buku dikembalikan', \App\Models\Loan::where('id_anggota', $profileMemberId)->where('status', 'returned')->with('book')->get(), 'Belum ada buku yang dikembalikan.'],
        'borrowed' => ['Buku dipinjam', \App\Models\Loan::where('id_anggota', $profileMemberId)->where('status', 'borrowed')->with('book')->get(), 'Belum ada buku yang sedang dipinjam.'],
    ];
@endphp
@foreach ($profileStatLists as $key => [$heading, $items, $emptyText])
    <dialog class="profile-stat-dialog" id="profile-stat-{{ $key }}" aria-labelledby="profile-stat-title-{{ $key }}">
        <button type="button" class="profile-stat-close" aria-label="Tutup" onclick="this.closest('dialog').close()">&times;</button>
        <h2 id="profile-stat-title-{{ $key }}">{{ $heading }}</h2>
        @forelse ($items as $item)
            <div class="profile-stat-row">
                @if ($item->book)
                    <img src="{{ asset('images/' . ($item->book->gambar ?: 'logo.png')) }}" alt="Cover buku" onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}'">
                    <div><h3>{{ $item->book->judul_buku }}</h3><p>{{ $item->book->pengarang }}</p></div>
                @else
                    <p>Informasi buku tidak tersedia.</p>
                @endif
            </div>
        @empty
            <p class="profile-stat-empty">{{ $emptyText }}</p>
        @endforelse
    </dialog>
@endforeach
<script>
    function openProfileStat(key) {
        const dialog = document.getElementById('profile-stat-' + key);
        if (dialog && !dialog.open) dialog.showModal();
    }
</script>

    @include('components.notification')
    @if (session('success'))
        <script>
            DAMRY.notify({
                type: 'success',
                title: 'Profil Berhasil Diperbarui',
                message: {{ Illuminate\Support\Js::from(session('success')) }}
            });
        </script>
    @endif
</body>
</html>