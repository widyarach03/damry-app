<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjaman - DAMRY</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap">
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
        /* Popup detail buku mengikuti Beranda */
        .book-modal { flex-wrap: wrap; }
        .modal-close { color: var(--red); }
        .modal-close:hover { color: #c90016; }
        .modal-synopsis { flex: 0 0 100%; border-top: 1px solid #ccc; padding-top: 14px; line-height: 1.55; font-size: 16px; color: #222; overflow-wrap: anywhere; }
        @media (max-width: 650px) { .modal-synopsis { font-size: 13px; } }
        @media (max-width: 370px) { .modal-synopsis { width: 100%; } }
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

                            <a href="{{ url('/pinjaman') }}" class="active">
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

                            <a href="{{ url('/profil') }}">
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
                    <h1>Pinjaman</h1>

                    <svg viewBox="0 0 24 24">
                        <path d="M12 5C9 2 4 2 2 3v17c3-1 7-1 10 2"/>
                        <path d="M12 5c3-3 8-3 10-2v17c-3-1-7-1-10 2"/>
                        <path d="M12 5v17"/>
                    </svg>
                </div>

                <p>Pantau pengajuan dan pinjaman bukumu. Kembalikan buku ke petugas Lapak Baca setelah selesai.</p>

            </header>

            <section class="content">

                <!-- SEARCH -->
                <div class="search-box">

                    <svg viewBox="0 0 24 24">
                        <circle cx="10.5" cy="10.5" r="7.5"/>
                        <path d="m16 16 5 5"/>
                    </svg>

                    <input type="text"
                           id="searchBook"
                           placeholder="Cari judul atau penulis buku"
                           autocomplete="off">

                </div>

                <!-- DAFTAR BUKU -->
                <section class="book-grid" id="bookGrid">

                    @php
                        $statusLabels = [
                            'pending' => 'Menunggu persetujuan',
                            'approved' => 'Disetujui - siap diambil',
                            'borrowed' => 'Sedang dipinjam',
                        ];
                    @endphp

                    @foreach ($loans as $index => $loan)
                        @php $book = $loan->book; @endphp
                        <article class="book-card" data-search="{{ strtolower(($book->title ?? '').' '.($book->author ?? '').' '.($statusLabels[$loan->status] ?? '')) }}">
                            <div class="book-cover">
                                <img src="{{ asset('images/'.($book->image ?? 'logo.png')) }}"
                                     alt="{{ $book->title ?? 'Buku' }}"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <div class="cover-fallback">{{ $book->title ?? 'Buku' }}</div>
                            </div>
                            <div class="loan-info">
                                <h3>{{ $book->title ?? 'Buku tidak tersedia' }}</h3>
                                <p>Penulis: {{ $book->author ?? '—' }}</p>
                                <p>Status: <span class="loan-status {{ $loan->status }}">{{ $statusLabels[$loan->status] ?? $loan->status }}</span></p>
                                <p>Tanggal pengajuan: {{ $loan->requested_at?->format('d/m/Y H:i') ?? '—' }}</p>
                                <p>Tanggal pinjam: {{ $loan->borrowed_at?->format('d/m/Y') ?? '—' }}</p>
                                <p>Batas pengembalian: {{ $loan->due_at?->format('d/m/Y') ?? 'Belum ditentukan' }}</p>
                                @if ($loan->status === 'borrowed')
                                    <p class="loan-location">Pengembalian dikonfirmasi oleh petugas setelah buku diterima.</p>
                                @elseif ($loan->status === 'approved')
                                    <p class="loan-location">Hubungi petugas Lapak Baca untuk pengambilan buku.</p>
                                @endif
                                <div class="loan-actions">
                                    <button type="button" class="view-button" onclick="openBookModal({{ $index }})">Lihat</button>
                                    @if ($loan->status === 'pending')
                                        <button type="button" class="view-button" data-url="{{ route('loans.cancel', ['id' => $loan->id]) }}" onclick="cancelLoan(this)">Batalkan Pengajuan</button>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach

                    <div class="empty-message" id="emptyMessage">
                        {{ $loans->isEmpty() ? 'Belum ada pinjaman aktif.' : 'Buku tidak ditemukan.' }}
                    </div>

                </section>

            </section>

        </main>

    </div>
</div>

<!-- POP-UP DETAIL BUKU -->
<div class="modal-overlay" id="bookModal" onclick="closeModalOutside(event)">

    <div class="book-modal">

        <button type="button"
                class="modal-close"
                onclick="closeBookModal()"
                aria-label="Tutup pop-up">
            &times;
        </button>

        <div class="modal-cover" id="modalCover">
            <img id="modalImage" src="" alt="Sampul buku">
            <div class="cover-fallback" id="modalFallback"></div>
        </div>

        <div class="modal-details">

            <h2 id="modalTitle">Judul Buku</h2>

            <p>
                <strong>Penulis:</strong>
                <span id="modalAuthor"></span>
            </p>

            <p>
                <strong>Tahun Terbit:</strong>
                <span id="modalYear"></span>
            </p>

            <p>
                <strong>Kategori / Genre:</strong>
                <span id="modalCategory"></span>
            </p>

        </div>

        <div class="modal-synopsis">
            <strong>Sinopsis:</strong>
            <span id="modalSynopsis"></span>
        </div>

    </div>

</div>

<script>
    // DATA BUKU DARI LARAVEL
    const books = {{ Illuminate\Support\Js::from($loans->pluck('book')->values()) }};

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

    // MEMBUKA POP-UP DETAIL BUKU
    function openBookModal(index) {
        const book = books[index];

        if (!book) return;

        const modal = document.getElementById('bookModal');
        const modalImage = document.getElementById('modalImage');
        const modalFallback = document.getElementById('modalFallback');

        document.getElementById('modalTitle').textContent = book.title;
        document.getElementById('modalAuthor').textContent = book.author;
        document.getElementById('modalYear').textContent = book.year || '—';
        document.getElementById('modalCategory').textContent = book.category || '—';
        document.getElementById('modalSynopsis').textContent = book.synopsis || 'Sinopsis belum tersedia.';

        // Mengatur gambar sampul
        modalImage.style.display = 'block';
        modalFallback.style.display = 'none';

        modalImage.src = "{{ asset('images') }}/" + (book.image || "logo.png");
        modalImage.alt = book.title;

        modalImage.onerror = function() {
            this.style.display = 'none';
            modalFallback.textContent = book.title;
            modalFallback.style.display = 'flex';
        };

        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    // MENUTUP POP-UP
    function closeBookModal() {
        document.getElementById('bookModal').classList.remove('show');
        document.body.style.overflow = '';
    }

    // MENUTUP POP-UP KETIKA KLIK DI LUAR KOTAK
    function closeModalOutside(event) {
        if (event.target.id === 'bookModal') {
            closeBookModal();
        }
    }

    // MENUTUP POP-UP DENGAN TOMBOL ESCAPE
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeBookModal();
        }
    });

    async function cancelLoan(button) {
        if (button.disabled) return;
        const confirmed = await DAMRY.confirm({
            title: 'Konfirmasi Pembatalan',
            message: 'Apakah kamu yakin ingin membatalkan pengajuan peminjaman ini?',
            confirmText: 'Ya, Batalkan'
        });
        if (!confirmed) return;
        button.disabled = true;
        try {
            const response = await fetch(button.dataset.url, {
                method: 'PATCH',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });
            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Pengajuan gagal dibatalkan.');
            }
            await DAMRY.notify({ type: 'success', title: 'Pengajuan Dibatalkan', message: data.message || 'Pengajuan peminjaman berhasil dibatalkan.' });
            window.location.reload();
        } catch (error) {
            await DAMRY.notify({ type: 'error', title: 'Pembatalan Gagal', message: error.message || 'Terjadi kesalahan. Silakan coba lagi.' });
            button.disabled = false;
        }
    }

    // PENCARIAN BUKU
    const searchInput = document.getElementById('searchBook');
    const bookCards = document.querySelectorAll('.book-card');
    const emptyMessage = document.getElementById('emptyMessage');

    if (bookCards.length === 0) emptyMessage.style.display = 'block';

    searchInput.addEventListener('input', function() {

        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        bookCards.forEach(function(card) {

            const text = card.getAttribute('data-search') || '';
            const match = text.includes(keyword);

            card.style.display = match ? 'flex' : 'none';

            if (match) {
                visibleCount++;
            }
        });

        emptyMessage.style.display =
            visibleCount === 0 ? 'block' : 'none';
    });
</script>

@include('components.notification')
</body>
</html>