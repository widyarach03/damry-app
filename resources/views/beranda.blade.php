<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - DAMRY</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #ffffff;
        }

        .viewport {
            width: 100%;
            height: 100dvh;
            padding: 8px;
            overflow: hidden;
            background: #fff;
        }

        /* LAYOUT UTAMA — DESKTOP */
        .dashboard {
            width: 100%;
            height: 100%;
            padding: 8px;
            border: 3px solid #1689d4;
            display: grid;
            grid-template-columns: minmax(230px, 300px) minmax(0, 1fr);
            gap: 10px;
            overflow: hidden;
            background: white;
        }

        /* SIDEBAR */
        .sidebar {
            width: 100%;
            min-width: 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            overflow: hidden;
        }

        .brand {
            width: 100%;
            height: 120px;
            min-height: 100px;
            background: #24100f;
            border-radius: 21px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            flex-shrink: 0;
        }

        .brand img {
            width: clamp(42px, 4vw, 58px);
            height: clamp(42px, 4vw, 58px);
            object-fit: contain;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-name {
            color: white;
            font-size: clamp(25px, 2.2vw, 34px);
            font-weight: bold;
            letter-spacing: -1px;
        }

        .brand-name span { color: #ed1020; }

        .brand-text p {
            color: #d3c7c7;
            font-size: 12px;
            margin-top: 3px;
        }

        .hamburger-button {
            display: none;
            width: 38px;
            height: 36px;
            margin-left: auto;
            padding: 7px;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 8px;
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
            border-radius: 2px;
            background: #fff;
        }

        .sidebar-menu {
            width: 100%;
            min-height: 0;
            flex: 1;
            background: #24100f;
            border-radius: 21px;
            padding: 38px 28px 25px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .menu-list {
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 15px;
            min-height: 48px;
            color: #ffffff;
            text-decoration: none;
            font-size: clamp(16px, 1.35vw, 21px);
            white-space: nowrap;
            transition: 0.2s;
        }

        .menu-link:hover { color: #ed1020; }

        .menu-link svg {
            width: 34px;
            height: 34px;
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
            gap: 14px;
        }

        .account-toggle {
            width: 100%;
            min-height: 48px;
            display: flex;
            align-items: center;
            gap: 14px;
            color: white;
            font-size: clamp(16px, 1.35vw, 21px);
            background: transparent;
            border: none;
            cursor: pointer;
            text-align: left;
        }

        .account-toggle .user-icon {
            width: 34px;
            height: 34px;
            fill: none;
            stroke: white;
            stroke-width: 1.6;
            flex-shrink: 0;
        }

        .account-toggle .arrow {
            width: 15px;
            height: 15px;
            fill: none;
            stroke: white;
            stroke-width: 1.5;
            transition: 0.2s;
            margin-left: auto;
        }

        .account-menu.open .arrow { transform: rotate(180deg); }

        .account-submenu {
            display: none;
            padding-left: 28px;
        }

        .account-menu.open .account-submenu { display: block; }

        .account-submenu a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-size: 17px;
            white-space: nowrap;
        }

        .account-submenu a:hover { color: #ed1020; }

        .account-submenu svg {
            width: 25px;
            height: 25px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.5;
            flex-shrink: 0;
        }

        .about-link {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 14px;
            color: #c9bdbd;
            font-size: clamp(16px, 1.35vw, 21px);
            text-decoration: none;
            white-space: nowrap;
            min-height: 42px;
        }

        .about-link img {
            width: 34px;
            height: 34px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.6;
            flex-shrink: 0;
            object-fit: contain;
        }

        /* KONTEN UTAMA */
        .main {
            width: 100%;
            height: 100%;
            min-width: 0;
            min-height: 0;
            display: flex;
            flex-direction: column;
            gap: 10px;
            overflow: hidden;
        }

        .header {
            width: 100%;
            min-height: 120px;
            flex: 0 0 120px;
            background: #24100f;
            border-radius: 21px;
            padding: 15px 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            overflow: hidden;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .header h1 {
            font-size: clamp(30px, 2.7vw, 43px);
            font-weight: bold;
        }

        .header-title svg {
            width: 49px;
            height: 49px;
            fill: none;
            stroke: white;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .header p {
            margin-top: 4px;
            font-size: clamp(13px, 1.2vw, 19px);
            color: #e5dddd;
            line-height: 1.35;
        }

        .content {
            width: 100%;
            flex: 1;
            min-height: 0;
            background: #eeeeee;
            border-radius: 21px;
            padding: 22px 17px 15px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* PENCARIAN */
        .search-box {
            width: 100%;
            height: 47px;
            min-height: 47px;
            background: #d5d5d5;
            border: 1px solid #b5b5b5;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0 17px;
            margin-bottom: 20px;
            flex-shrink: 0;
        }

        .search-box svg {
            width: 25px;
            height: 25px;
            fill: none;
            stroke: #222;
            stroke-width: 2;
            stroke-linecap: round;
            flex-shrink: 0;
        }

        .search-box input {
            width: 100%;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #222;
            font-size: clamp(14px, 1.2vw, 19px);
            min-width: 0;
        }

        .search-box input::placeholder { color: white; }

        /* KARTU STATISTIK */
        .statistics {
            width: 100%;
            min-height: 105px;
            height: 125px;
            flex: 0 0 125px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 220px));
            justify-content: space-evenly;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .stat-card {
            width: 100%;
            min-width: 0;
            height: 125px;
            background: #ed071b;
            border-radius: 19px;
            color: white;
            padding: 13px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .stat-card svg {
            width: 35px;
            height: 35px;
            fill: none;
            stroke: white;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .stat-card h2 {
            font-size: clamp(25px, 2.5vw, 40px);
            font-weight: bold;
            line-height: 1;
        }

        .stat-card p {
            font-size: clamp(10px, 0.9vw, 14px);
            font-weight: bold;
            white-space: nowrap;
        }

        /* BUKU POPULER */
        .popular {
            width: 100%;
            flex: 1;
            min-height: 0;
            border-top: 1px solid #999999;
            padding: 15px 8px 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .popular h2 {
            font-size: clamp(21px, 1.9vw, 29px);
            font-weight: 600;
            margin-bottom: 14px;
            flex-shrink: 0;
        }

        .book-container {
            width: 100%;
            flex: 1;
            min-height: 0;
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 132px));
            justify-content: space-between;
            align-content: start;
            gap: 12px;
            overflow: hidden;
        }

        .book {
            width: 100%;
            max-width: 112px;
            height: auto;
            aspect-ratio: auto;
            background: transparent;
            border-radius: 3px;
            overflow: visible;
            align-self: start;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }

        .book img {
            width: 100%;
            height: auto;
            aspect-ratio: 3 / 5;
            display: block;
            object-fit: contain;
            background: #333;
            border-radius: 3px;
        }

        .book-placeholder {
            display: none;
            width: 100%;
            aspect-ratio: 3 / 5;
            background: linear-gradient(145deg, #a51c20, #24100f);
            color: white;
            font-size: 13px;
            font-weight: bold;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 8px;
        }

        .book-title {
            width: 100%;
            color: #222;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.35;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .empty-message {
            display: none;
            grid-column: 1 / -1;
            text-align: center;
            padding: 20px;
            color: #555;
            font-size: 16px;
        }

        /* LAPTOP KECIL / TABLET LANDSCAPE */
        @media (max-width: 1200px) {
            .dashboard {
                grid-template-columns: minmax(190px, 235px) minmax(0, 1fr);
            }

            .brand { gap: 9px; }
            .sidebar-menu { padding: 30px 18px 20px; }
            .menu-list { gap: 18px; }

            .statistics {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card { padding: 11px; }
            .book-container {
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 10px;
            }
        }

        /* TABLET PORTRAIT */
        @media (max-width: 900px) {
            .viewport { padding: 6px; }
            .dashboard {
                padding: 6px;
                grid-template-columns: 175px minmax(0, 1fr);
                gap: 8px;
            }

            .brand {
                height: 100px;
                min-height: 90px;
                flex-direction: column;
                gap: 3px;
            }

            .brand img {
                width: 35px;
                height: 35px;
            }

            .brand-name { font-size: 24px; }
            .brand-text p { font-size: 9px; }
            .sidebar-menu { padding: 25px 13px 18px; }
            .menu-link, .account-toggle, .about-link {
                gap: 9px;
                font-size: 15px;
            }
            .menu-link svg, .account-toggle .user-icon, .about-link img {
                width: 27px;
                height: 27px;
            }

            .header {
                min-height: 100px;
                flex-basis: 100px;
                padding: 12px 18px;
            }

            .header h1 { font-size: 31px; }
            .header-title svg { width: 36px; height: 36px; }
            .header p { font-size: 13px; }

            .content { padding: 15px 12px 10px; }
            .search-box { margin-bottom: 13px; }
            .statistics {
                height: auto;
                min-height: 0;
                flex-basis: 112px;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 7px;
                margin-bottom: 14px;
            }

            .stat-card {
                height: 105px;
                border-radius: 14px;
                padding: 9px;
            }

            .stat-card svg { width: 26px; height: 26px; }
            .stat-card h2 { font-size: 27px; }
            .stat-card p {
                font-size: 10px;
                white-space: normal;
            }

            .popular { padding-top: 10px; }
            .popular h2 { margin-bottom: 10px; font-size: 22px; }
            .book-container {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                justify-items: center;
                justify-content: center;
                gap: 8px;
            }

            .book {
                width: min(100%, 72px);
                aspect-ratio: auto;
            }
        }

        @media (max-width: 900px) {
            .book-title { font-size: 11px; }
        }

        /* HP */
        @media (max-width: 600px) {
            /* HP: halaman boleh digulir agar seluruh buku tetap terlihat */
            html, body {
                width: 100%;
                min-height: 100%;
                height: auto;
                overflow-x: hidden;
                overflow-y: auto;
            }

            .viewport {
                width: 100%;
                min-height: 100dvh;
                height: auto;
                padding: 4px;
                overflow: visible;
            }

            .dashboard {
                width: 100%;
                height: auto;
                min-height: 100dvh;
                display: flex;
                flex-direction: column;
                gap: 6px;
                padding: 5px;
                border-width: 2px;
                overflow: visible;
            }

            .sidebar {
                height: auto;
                flex: 0 0 auto;
                gap: 5px;
                overflow: visible;
                position: relative;
            }

            .brand {
                height: 48px;
                min-height: 48px;
                flex-direction: row;
                justify-content: flex-start;
                padding: 0 12px;
                border-radius: 12px;
                gap: 8px;
            }

            .brand img {
                width: 31px;
                height: 31px;
            }

            .brand-name { font-size: 22px; }
            .brand-text p { display: none; }

            .hamburger-button {
                display: flex;
            }

            .sidebar-menu {
                display: none;
                position: absolute;
                top: 56px;
                right: 5px;
                width: min(250px, calc(100vw - 28px));
                height: auto;
                min-height: 0;
                padding: 16px;
                border-radius: 12px;
                overflow: visible;
                z-index: 20;
                box-shadow: 0 8px 22px rgba(0,0,0,.28);
            }

            .sidebar.mobile-open .sidebar-menu {
                display: flex;
            }

            .menu-list {
                height: auto;
                flex-direction: column;
                align-items: stretch;
                justify-content: flex-start;
                gap: 10px;
            }

            .menu-link {
                min-height: 40px;
                height: 40px;
                gap: 10px;
                font-size: 14px;
            }

            .menu-link svg {
                width: 23px;
                height: 23px;
            }

            .account-menu {
                position: relative;
                gap: 5px;
            }

            .account-toggle {
                width: 100%;
                min-height: 40px;
                height: 40px;
                gap: 10px;
                font-size: 14px;
            }

            .account-toggle .user-icon {
                width: 23px;
                height: 23px;
            }

            .account-toggle .arrow {
                width: 13px;
                height: 13px;
                margin-left: auto;
            }

            .account-submenu {
                position: static;
                min-width: 0;
                padding: 7px 0 5px 30px;
                background: transparent;
                border-radius: 0;
                box-shadow: none;
            }

            .account-submenu a { font-size: 13px; }
            .account-submenu svg { width: 19px; height: 19px; }

            .about-link {
                margin-top: 8px;
                min-height: 40px;
                height: 40px;
                gap: 10px;
                font-size: 14px;
            }

            .about-link img {
                width: 23px;
                height: 23px;
            }

            .main {
                width: 100%;
                height: auto;
                flex: 0 0 auto;
                min-height: 0;
                gap: 6px;
                overflow: visible;
            }

            .header {
                min-height: 67px;
                flex: 0 0 67px;
                padding: 8px 12px;
                border-radius: 12px;
            }

            .header-title { gap: 7px; }
            .header h1 { font-size: 23px; }
            .header-title svg { width: 25px; height: 25px; }
            .header p {
                margin-top: 2px;
                font-size: 10px;
                line-height: 1.25;
            }

            .content {
                width: 100%;
                height: auto;
                flex: 0 0 auto;
                min-height: 0;
                padding: 10px 9px 14px;
                border-radius: 12px;
                overflow: visible;
            }

            .search-box {
                height: 34px;
                min-height: 34px;
                padding: 0 10px;
                gap: 7px;
                margin-bottom: 9px;
            }

            .search-box svg { width: 18px; height: 18px; }
            .search-box input { font-size: 12px; }

            .statistics {
                height: auto;
                min-height: 0;
                flex: 0 0 auto;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 7px;
                margin-bottom: 10px;
            }

            .stat-card {
                height: clamp(57px, 10.5dvh, 78px);
                border-radius: 10px;
                padding: 6px 9px;
            }

            .stat-card svg { width: 20px; height: 20px; }
            .stat-card h2 { font-size: clamp(19px, 5vw, 26px); }
            .stat-card p { font-size: 9px; }

            .popular {
                width: 100%;
                flex: 0 0 auto;
                min-height: 0;
                padding: 8px 3px 4px;
                overflow: visible;
            }

            .popular h2 {
                font-size: 17px;
                margin-bottom: 7px;
            }

            .book-container {
                width: 100%;
                height: auto;
                flex: 0 0 auto;
                min-height: 0;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                grid-auto-rows: auto;
                justify-items: center;
                align-content: start;
                gap: 14px 8px;
                overflow: visible;
            }

            .book {
                width: min(100%, clamp(58px, 18vw, 92px));
                max-width: 92px;
                height: auto;
                border-radius: 3px;
                overflow: visible;
            }

            .book img {
                width: 100%;
                height: auto;
                aspect-ratio: 3 / 5;
                object-fit: contain;
            }

            .book-placeholder {
                font-size: 9px;
                padding: 4px;
            }

            .book-title {
                font-size: 10px;
                line-height: 1.25;
            }

            .empty-message {
                font-size: 12px;
                padding: 10px;
            }
        }

        /* HP SANGAT KECIL / LAYAR PENDEK */
        @media (max-width: 380px) {
            .menu-link { font-size: 10px; gap: 3px; }
            .menu-link svg { width: 17px; height: 17px; }
            .account-toggle { font-size: 10px; gap: 3px; }
            .account-toggle .user-icon { width: 17px; height: 17px; }
            .about-link { font-size: 10px; gap: 3px; }
            .about-link img { width: 17px; height: 17px; }
            .header p { font-size: 9px; }
            .stat-card p { font-size: 8px; }
        }

        @media (max-height: 650px) and (min-width: 601px) {
            .header {
                min-height: 90px;
                flex-basis: 90px;
            }

            .brand {
                height: 90px;
                min-height: 90px;
            }

            .sidebar-menu { padding-top: 22px; }
            .content { padding-top: 12px; }
            .search-box { height: 39px; min-height: 39px; margin-bottom: 10px; }
            .statistics {
                height: 95px;
                flex-basis: 95px;
                margin-bottom: 10px;
            }
            .stat-card { height: 95px; padding: 8px 12px; }
            .stat-card svg { width: 27px; height: 27px; }
            .stat-card h2 { font-size: 29px; }
            .popular { padding-top: 8px; }
            .popular h2 { font-size: 21px; margin-bottom: 8px; }
        }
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
            color: #ed071b;
            font-size: 25px;
            line-height: 1;
            cursor: pointer;
        }

        .modal-close:hover {
            color: #ed071b;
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

        .book { cursor: pointer; }
        .book:focus-visible { outline: 2px solid #ed071b; outline-offset: 3px; }
        .book-modal { flex-wrap: wrap; }
        .modal-synopsis { flex: 0 0 100%; border-top: 1px solid #ccc; padding-top: 14px; line-height: 1.55; overflow-wrap: anywhere; }
        .modal-details { overflow-wrap: anywhere; }
        @media (max-width: 600px) {
            .modal-overlay { padding: 12px; }
            .book-modal { max-height: 88vh; gap: 12px; padding: 35px 14px 18px; }
            .modal-cover { width: 105px; min-width: 105px; }
            .modal-details { font-size: 12px; }
            .modal-details h2 { font-size: 16px; }
        }
        @media (max-width: 370px) {
            .book-modal { display: block; }
            .modal-cover { margin: 0 auto 12px; }
        }
    </style>
</head>

<body>

<div class="viewport">

    <div class="dashboard" id="dashboard">

        <!-- =================================
             SIDEBAR
        ================================= -->

        <aside class="sidebar">

            <!-- LOGO -->
            <div class="brand">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="DAMRY Logo"
                >

                <div class="brand-text">

                    <div class="brand-name">
                        <span>DAM</span>RY
                    </div>

                    <p>Direct Action Movement</p>

                </div>

                <button type="button" class="hamburger-button" id="hamburgerButton"
                        aria-label="Buka menu navigasi" aria-expanded="false"
                        onclick="toggleSidebarMenu()">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>

            </div>

            <!-- MENU -->
            <div class="sidebar-menu">

                <nav class="menu-list">

                    <!-- BERANDA -->
                    <a href="{{ url('/beranda') }}"
                       class="menu-link">

                        <svg viewBox="0 0 24 24">
                            <path d="M3 10.5L12 3l9 7.5"/>
                            <path d="M5 9.5V21h14V9.5"/>
                            <path d="M9 21v-7h6v7"/>
                        </svg>

                        <span>Beranda</span>

                    </a>

                    <!-- KATALOG -->
                    <a href="{{ url('/katalog') }}"
                       class="menu-link">

                        <svg viewBox="0 0 24 24">
                            <path d="M12 5C9 2 4 2 2 3v17c3-1 7-1 10 2"/>
                            <path d="M12 5c3-3 8-3 10-2v17c-3-1-7-1-10 2"/>
                            <path d="M12 5v17"/>
                        </svg>

                        <span>Katalog</span>

                    </a>

                    <!-- ACCOUNT -->
                    <div class="account-menu open" id="accountMenu">

                        <button
                            type="button"
                            class="account-toggle"
                            onclick="toggleAccount()"
                        >

                            <svg class="user-icon" viewBox="0 0 24 24">
                                <circle cx="12" cy="7" r="4"/>
                                <path d="M4 21c0-5 3-8 8-8s8 3 8 8z"/>
                            </svg>

                            <span>Account</span>

                            <svg class="arrow" viewBox="0 0 24 24">
                                <path d="m6 9 6 6 6-6"/>
                            </svg>

                        </button>

                        <div class="account-submenu">

                            <a href="{{ url('/register') }}">

                                <svg viewBox="0 0 24 24">
                                    <circle cx="10" cy="7" r="4"/>
                                    <path d="M2 21c0-5 3-8 8-8"/>
                                    <path d="M19 8v8M15 12h8"/>
                                </svg>

                                <span>Create Account</span>

                            </a>

                        </div>

                    </div>

                </nav>

                <!-- TENTANG KAMI -->
                <a href="{{ url('/tentang-kami') }}"
                   class="about-link">

                    <img src="{{ asset('images/logo.png') }}" alt="Logo DAMRY">

                    <span>Tentang kami</span>

                </a>

            </div>

        </aside>


        <!-- =================================
             KONTEN UTAMA
        ================================= -->

        <main class="main">

            <!-- HEADER -->
            <header class="header">

                <div class="header-title">

                    <h1>Beranda</h1>

                    <svg viewBox="0 0 24 24">
                        <path d="M12 5C9 2 4 2 2 3v17c3-1 7-1 10 2"/>
                        <path d="M12 5c3-3 8-3 10-2v17c-3-1-7-1-10 2"/>
                        <path d="M12 5v17"/>
                    </svg>

                </div>

                <p>
                    Selamat datang di DAMRY! Jelajahi koleksi buku dan pantau aktivitas membacamu di sini.
                </p>

            </header>


            <!-- PANEL -->
            <section class="content">

                <!-- SEARCH -->
                <div class="search-box">

                    <svg viewBox="0 0 24 24">
                        <circle cx="10.5" cy="10.5" r="7.5"/>
                        <path d="m16 16 5 5"/>
                    </svg>

                    <input
                        type="text"
                        id="searchBook"
                        placeholder="Cari judul atau penulis buku"
                        autocomplete="off"
                    >

                </div>


                <!-- STATISTIK -->
                <section class="statistics">

                    <!-- TOTAL BUKU -->
                    <div class="stat-card">

                        <svg viewBox="0 0 24 24">
                            <path d="M3 4h5l4 14H7z"/>
                            <path d="M10 4h5l4 14h-5z"/>
                            <path d="M3 20h19"/>
                        </svg>

                        <h2>0</h2>

                        <p>Total Buku</p>

                    </div>


                    <!-- TERSEDIA -->
                    <div class="stat-card">

                        <svg viewBox="0 0 24 24">
                            <path d="M12 5C9 2 4 2 2 3v17c3-1 7-1 10 2"/>
                            <path d="M12 5c3-3 8-3 10-2v17c-3-1-7-1-10 2"/>
                            <path d="M12 5v17"/>
                        </svg>

                        <h2>0</h2>

                        <p>Tersedia</p>

                    </div>


                    <!-- DIPINJAM -->
                    <div class="stat-card">

                        <svg viewBox="0 0 24 24">
                            <path d="M5 3h14v18H5z"/>
                            <path d="M9 3v8l3-2 3 2V3"/>
                        </svg>

                        <h2>0</h2>

                        <p>Dipinjam</p>

                    </div>


                    <!-- DIKEMBALIKAN -->
                    <div class="stat-card">

                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="m6 12 4 4 8-9"/>
                        </svg>

                        <h2>0</h2>

                        <p>Dikembalikan</p>

                    </div>

                </section>


                <!-- BUKU POPULER -->
                <section class="popular">

                    <h2>Buku Populer</h2>

                    <div class="book-container">

                        @php
                            $popularBooks = \App\Models\Book::orderBy('id_buku')->limit(6)->get();
                        @endphp

                        @foreach ($popularBooks as $book)
                            <div class="book" role="button" tabindex="0" aria-haspopup="dialog"
                                 data-title="{{ $book->judul_buku }}"
                                 data-author="{{ $book->pengarang }}"
                                 data-year="{{ $book->tahun_terbit }}"
                                 data-category="{{ $book->kategori }}"
                                 data-stock="{{ $book->stok }}"
                                 data-synopsis="{{ $book->sinopsis }}"
                                 data-image="{{ $book->gambar ? asset('images/' . $book->gambar) : '' }}"
                                 data-search="{{ $book->judul_buku }} {{ $book->pengarang }}">
                                <img
                                    src="{{ asset('images/' . ($book->gambar ?: 'logo.png')) }}"
                                    alt="{{ $book->judul_buku }}"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                >
                                <div class="book-placeholder">{{ $book->judul_buku }}</div>
                                <div class="book-title">{{ $book->judul_buku }}</div>
                            </div>
                        @endforeach

                        <!-- PESAN PENCARIAN -->
                        <div class="empty-message" id="emptyMessage">
                            Buku tidak ditemukan.
                        </div>

                    </div>

                </section>

            </section>

        </main>

    </div>

</div>


<!-- =================================
     JAVASCRIPT
================================= -->

<!-- POP-UP DETAIL BUKU -->
<div class="modal-overlay" id="bookModal" onclick="closeModalOutside(event)">

    <div class="book-modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">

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

            <p><strong>Stok tersedia:</strong> <span id="modalStock"></span></p>
        </div>
        <div class="modal-synopsis">
            <strong>Sinopsis:</strong>
            <span id="modalSynopsis"></span>
        </div>

    </div>

</div>

<script>

    /* =================================
       MENU HAMBURGER RESPONSIF
    ================================= */

    function toggleSidebarMenu() {
        const sidebar = document.querySelector('.sidebar');
        const button = document.getElementById('hamburgerButton');

        sidebar.classList.toggle('mobile-open');
        button.setAttribute(
            'aria-expanded',
            sidebar.classList.contains('mobile-open') ? 'true' : 'false'
        );
    }

    /* =================================
       DROPDOWN ACCOUNT
    ================================= */

    function toggleAccount() {

        const accountMenu =
            document.getElementById('accountMenu');

        accountMenu.classList.toggle('open');

    }


    /* =================================
       SEARCH BUKU
    ================================= */

    const searchInput =
        document.getElementById('searchBook');

    const books =
        document.querySelectorAll('.book');

    const emptyMessage =
        document.getElementById('emptyMessage');


    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();

        let found = 0;

        books.forEach(function (book) {

            const bookName =
                book.getAttribute('data-search').toLowerCase();

            if (bookName.includes(keyword)) {

                book.style.display = 'flex';
                found++;

            } else {

                book.style.display = 'none';

            }

        });

        emptyMessage.style.display =
            found === 0 ? 'block' : 'none';

    });


    let previousBookFocus = null;
    const bookModal = document.getElementById('bookModal');
    function openBookModal(card) {
        previousBookFocus = card;
        const data = card.dataset;
        const fields = {Title: data.title, Author: data.author, Year: data.year, Category: data.category, Stock: data.stock, Synopsis: data.synopsis || 'Sinopsis belum tersedia.'};
        Object.entries(fields).forEach(([key, value]) => {
            document.getElementById('modal' + key).textContent = value || '—';
        });
        const image = document.getElementById('modalImage');
        const fallback = document.getElementById('modalFallback');
        fallback.textContent = data.title;
        const showFallback = () => { image.style.display = 'none'; fallback.style.display = 'flex'; };
        image.onerror = showFallback;
        image.alt = data.title;
        if (data.image) {
            image.style.display = 'block'; fallback.style.display = 'none'; image.src = data.image;
        } else { image.removeAttribute('src'); showFallback(); }
        bookModal.classList.add('show');
        bookModal.querySelector('.modal-close').focus();
    }
    function closeBookModal() {
        bookModal.classList.remove('show');
        if (previousBookFocus) previousBookFocus.focus();
    }
    function closeModalOutside(event) {
        if (event.target === bookModal) closeBookModal();
    }
    books.forEach(card => {
        card.addEventListener('click', () => openBookModal(card));
        card.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openBookModal(card); }
        });
    });
    document.addEventListener('keydown', event => {
        if (!bookModal.classList.contains('show')) return;
        if (event.key === 'Escape') closeBookModal();
        if (event.key === 'Tab') { event.preventDefault(); bookModal.querySelector('.modal-close').focus(); }
    });

</script>

</body>
</html>