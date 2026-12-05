<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat - Direct Action Movement</title>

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
    /* KONTEN RIWAYAT */

        .main-content {
            padding: 3px 12px 15px 0;
            min-width: 0;
        }

        /* SEARCH */

        .search-box {
            width: 94%;
            height: 43px;
            background: #c3bfbf;
            border: 1px solid #8c8585;
            border-radius: 30px;
            display: flex;
            align-items: center;
            padding: 0 15px;
            gap: 12px;
            margin-bottom: 12px;
        }

        .search-box svg {
            width: 23px;
            height: 23px;
            flex-shrink: 0;
            color: #252525;
        }

        .search-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 16px;
            color: #222;
        }

        .search-box input::placeholder {
            color: white;
            opacity: 1;
        }

        /* DAFTAR BUKU */

        .history-list {
            padding: 0 10px 0 25px;
        }

        .history-item {
            display: flex;
            align-items: center;
            gap: 40px;
            padding: 15px 25px 20px;
            border-bottom: 1px solid #999;
        }

        .book-cover {
            width: 130px;
            height: 200px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .book-info {
            flex: 1;
            min-width: 0;
        }

        .book-info h3 {
            font-size: 19px;
            font-weight: 500;
            color: #111;
            margin-bottom: 3px;
        }

        .book-info p {
            font-size: 14px;
            font-weight: 300;
            color: #222;
            line-height: 1.7;
        }

        .book-details {
            margin-top: 10px;
        }

        /* TOMBOL */

        .book-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 10px;
        }

        .action-btn {
            border: none;
            background: var(--red);
            color: white;
            border-radius: 30px;
            padding: 7px 25px;
            font-size: 17px;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 3px 2px rgba(0, 0, 0, 0.2);
            transition: 0.2s;
        }

        .action-btn:hover {
            background: #c90012;
            transform: translateY(-2px);
        }

        .view-btn {
            min-width: 140px;
        }

        .borrow-btn {
            min-width: 175px;
        }

        /* PESAN PENCARIAN KOSONG */

        .empty-message {
            display: none;
            text-align: center;
            color: #777;
            font-size: 15px;
            padding: 50px 15px;
        }

        /* POPUP DETAIL BUKU — mengikuti Beranda */
        #bookModal { position: fixed; inset: 0; background: rgba(0,0,0,.55); display: none; align-items: center; justify-content: center; z-index: 9999; padding: 20px; }
        #bookModal.show { display: flex; }
        #bookModal .modal-content { position: relative; width: min(100%,650px); max-width: 650px; max-height: 85vh; overflow-y: auto; display: flex; align-items: flex-start; gap: 18px; padding: 30px 22px; background: #f8f8f8; border: 1px solid #bdbdbd; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,.3); text-align: left; animation: modalShow .2s ease; }
        #bookModal .modal-close { position: absolute; top: 10px; right: 13px; width: 28px; height: 28px; border: 0; background: transparent; color: var(--red); font-size: 25px; line-height: 1; cursor: pointer; }
        #bookModal .history-modal-cover { width: 145px; flex: 0 0 145px; aspect-ratio: 3 / 5; padding: 8px; border-radius: 9px; background: linear-gradient(145deg,#a61d23,#24100f); display: flex; align-items: center; justify-content: center; overflow: hidden; }
        #bookModal .history-modal-cover img { width: 100%; height: 100%; object-fit: contain; }
        #bookModal .history-modal-info { flex: 1; min-width: 0; padding-right: 8px; color: #222; font-size: 14px; line-height: 1.55; overflow-wrap: anywhere; }
        #bookModal h3 { margin: 0 0 8px; padding-right: 15px; color: #24100f; font-size: 19px; line-height: 1.3; }
        #bookModal p { margin-bottom: 4px; }
        #bookModal .action-btn { margin-top: 14px; }
        @media(max-width:650px) { #bookModal { padding: 12px; } #bookModal .modal-content { gap: 12px; padding: 35px 14px 18px; } #bookModal .history-modal-cover { width: 105px; flex-basis: 105px; } #bookModal .history-modal-info { font-size: 12px; } #bookModal h3 { font-size: 16px; } }
        @media(max-width:370px) { #bookModal .modal-content { flex-direction: column; } #bookModal .history-modal-cover { flex: none; } #bookModal .history-modal-info { width: 100%; } }

        .status-returned { color: #176b38; }
        .status-rejected { color: #b91c1c; }
        .status-cancelled { color: #666; }
        .action-btn:disabled { background: #888; cursor: not-allowed; transform: none; }
        .modal-content { max-height: 85vh; overflow-y: auto; }
        
.history-list { flex: 1; min-height: 0; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #888 #eee; }
.search-box { width: 100%; height: 35px; min-height: 35px; border-color: #999; }
.search-box input { font-size: 13px; }
.search-box input::placeholder { color: #555; }
.search-box svg { width: 18px; height: 18px; }
.action-btn { font-size: 13px; min-height: 32px; }
@media(max-width: 1000px) { .history-item { gap: 20px; padding: 15px 5px 20px; } .book-cover { width: 110px; height: 170px; } .action-btn { min-width: 0; padding: 7px 20px; } .book-info p { font-size: 12px; } .history-list { padding-left: 10px; } }
@media(max-width: 768px) { .history-list { overflow: visible; padding: 0; } .history-item { gap: 15px; } .book-cover { width: 95px; height: 145px; } .book-info h3 { font-size: 15px; } .book-info p { font-size: 11px; } .book-actions { gap: 7px; flex-wrap: wrap; } .action-btn { font-size: 12px; padding: 7px 15px; } }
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

                            <a href="{{ url('/riwayat') }}" class="active">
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

            <h1>Riwayat</h1>

            <svg viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <path d="M12 7C9 4 5 4 2 5v14c4-1 7 0 10 3"/>
                <path d="M12 7c3-3 7-3 10-2v14c-4-1-7 0-10 3"/>
                <path d="M12 7v15"/>

            </svg>

        </div>

        <p>
            Lihat kembali jejak bacaan dan pinjam ulang buku favoritmu.
        </p>

    </header>
<section class="content">

        {{-- SEARCH --}}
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
                   autocomplete="off"
                   oninput="searchBooks()">

        </div>

        <div class="history-list">

            @forelse ($loans as $loan)
                @php
                    $title = $loan->judul_buku;
                    $status = ['returned' => 'Dikembalikan', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan'][$loan->status] ?? $loan->status;
                @endphp
                <div class="history-item" data-title="{{ $title }}" data-author="{{ $loan->pengarang }}" data-url="{{ route('loans.store', $loan->id_buku) }}">
                    <img src="{{ asset('images/'.($loan->gambar ?: 'logo.png')) }}" alt="{{ $title }}" class="book-cover" onerror="this.onerror=null;this.src='{{ asset('images/logo.png') }}';">
                    <div class="book-info">
                        <h3>{{ $title }}</h3>
                        <p>Tanggal pengajuan: {{ $loan->tanggal_pengajuan ? \Illuminate\Support\Carbon::parse($loan->tanggal_pengajuan)->format('d/m/Y H:i') : '—' }}</p>
                        <p>Tanggal pinjam: {{ $loan->tanggal_pinjam ? \Illuminate\Support\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y') : '—' }}</p>
                        <p>Tanggal pengembalian: {{ $loan->tanggal_kembali ? \Illuminate\Support\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y') : '—' }}</p>
                        <div class="book-details">
                            <p>Status: <strong class="status-{{ $loan->status }}">{{ $status }}</strong></p>
                        </div>
                        <div class="book-actions">
                            <button type="button" class="action-btn view-btn" onclick="viewBook(this)">Lihat</button>
                            <button type="button" class="action-btn borrow-btn" onclick="borrowAgain(this)" @disabled($loan->stok <= 0)>{{ $loan->stok > 0 ? 'Pinjam Lagi' : 'Stok Habis' }}</button>
                        </div>
                    </div>
                </div>
            @empty
                <p class="empty-message" style="display:block">Belum ada riwayat peminjaman.</p>
            @endforelse
            <div class="empty-message" id="emptyMessage">Buku yang kamu cari tidak ditemukan.</div>

        </div>

    </section>
</main>
</div>
</div>
{{-- POPUP DETAIL BUKU --}}
<div class="modal" id="bookModal">

    <div class="modal-content"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalTitle">

        <button type="button"
                class="modal-close"
                aria-label="Tutup detail buku"
                onclick="closeModal()">
            ×
        </button>

        <div class="history-modal-cover">
            <img id="modalCover" src="" alt="Cover buku">
        </div>
        <div class="history-modal-info">
            <h3 id="modalTitle"></h3>
            <p id="modalAuthor"></p>
            <div id="modalDetails"></div>
            <button type="button" class="action-btn" onclick="closeModal()">Tutup</button>
        </div>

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

    // PENCARIAN BERDASARKAN JUDUL ATAU PENULIS
    function searchBooks() {

        const keyword = document
            .getElementById('searchInput')
            .value
            .toLowerCase()
            .trim();

        const books =
            document.querySelectorAll('.history-item');

        let totalFound = 0;

        books.forEach(function (book) {

            const title =
                book.dataset.title.toLowerCase();

            const author =
                book.dataset.author.toLowerCase();

            if (
                title.includes(keyword) ||
                author.includes(keyword)
            ) {

                book.style.display = 'flex';
                totalFound++;

            } else {

                book.style.display = 'none';

            }
        });

        document.getElementById('emptyMessage')
            .style.display =
                books.length > 0 && totalFound === 0 ? 'block' : 'none';
    }

    // MELIHAT DETAIL RIWAYAT BUKU
    function viewBook(button) {

        const book = button.closest('.history-item');

        const cover =
            book.querySelector('.book-cover');

        document.getElementById('modalCover').src =
            cover.src;

        document.getElementById('modalTitle').textContent =
            book.dataset.title;

        document.getElementById('modalAuthor').textContent =
            'Penulis: ' + book.dataset.author;

        const details =
            document.getElementById('modalDetails');

        details.replaceChildren();

        book.querySelectorAll('.book-info p')
            .forEach(function (paragraph) {

                details.appendChild(
                    paragraph.cloneNode(true)
                );
            });

        document.getElementById('bookModal')
            .classList.add('show');
    }

    // MENUTUP POPUP
    function closeModal() {

        document.getElementById('bookModal')
            .classList.remove('show');
    }

    // MENUTUP POPUP KETIKA KLIK DI LUAR
    document.getElementById('bookModal')
        .addEventListener('click', function (event) {

            if (event.target === this) {
                closeModal();
            }
        });

    // MENUTUP POPUP DENGAN TOMBOL ESC
    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            closeModal();
        }
    });

    // PINJAM ULANG BUKU
    async function borrowAgain(button) {
        const book = button.closest('.history-item');
        if (button.disabled) return;
        const confirmed = await DAMRY.confirm({
            title: 'Konfirmasi Peminjaman',
            message: 'Ajukan peminjaman kembali buku "' + book.dataset.title + '"?',
            confirmText: 'Ya, Pinjam'
        });
        if (!confirmed) return;
        button.disabled = true;
        try {
            const response = await fetch(book.dataset.url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                credentials: 'same-origin'
            });
            const data = await response.json();
            if (!response.ok || !data.success) throw new Error(data.message || 'Pengajuan gagal.');
            await DAMRY.notify({ type: 'success', title: 'Peminjaman Berhasil Diajukan', message: data.message || 'Pengajuan peminjaman berhasil.' });
            window.location.href = @json(route('pinjaman'));
        } catch (error) {
            await DAMRY.notify({ type: 'error', title: 'Pengajuan Gagal', message: error.message || 'Terjadi kesalahan. Silakan coba lagi.' });
            button.disabled = false;
        }
    }

</script>

@include('components.notification')
</body>
</html>