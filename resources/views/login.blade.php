<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Direct Action Movement</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: Arial, sans-serif;
            width: 100%;
            height: 100vh;
            overflow-y: auto;
            padding: 0;
            margin: 0;
        }

        .login-container {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            max-width: none;

            background:
                radial-gradient(ellipse at 5% 5%, #c9272c 0%, transparent 38%),
                radial-gradient(ellipse at 95% 10%, #a92b2e 0%, transparent 38%),
                radial-gradient(ellipse at 50% 100%, #d52b30 0%, transparent 48%),
                radial-gradient(ellipse at 50% 0%, #4e2527 0%, transparent 42%),
                radial-gradient(ellipse at 0% 100%, #542526 0%, transparent 42%),
                radial-gradient(ellipse at 100% 100%, #572526 0%, transparent 42%),
                #8e292c;

            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 20px;
        }

        .login-content {
            width: 100%;
            max-width: 380px;
        }

        .logo {
            width: 160px;
            height: 160px;
            margin: 0 auto 18px;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        h1 {
            font-size: 19px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .input-group {
            width: 100%;
            height: 42px;
            background: #d59c9d;
            border-radius: 13px;
            display: flex;
            align-items: center;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .input-icon {
            width: 36px;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #222;
            border-right: 1px solid rgba(0, 0, 0, 0.3);
            flex-shrink: 0;
        }

        .input-icon svg {
            width: 21px;
            height: 21px;
            stroke: currentColor;
        }

        .input-group input {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            padding: 0 10px;
            font-size: 12px;
            color: #222;
        }

        .input-group input::placeholder {
            color: #333;
            opacity: 1;
        }

        .password-toggle {
            width: 38px;
            height: 100%;
            border: none;
            background: transparent;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #222;
        }

        .password-toggle svg {
            width: 17px;
            height: 17px;
        }

        .login-button {
            width: 55%;
            height: 35px;
            margin-top: 1px;
            border: none;
            border-radius: 20px;
            background: #d59c9d;
            color: #222;
            font-size: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: white;
        }

        .extra-links {
            margin-top: 6px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 17px;
            font-size: 10px;
        }

        .extra-links a {
            color: white;
            text-decoration: none;
        }

        .extra-links a:hover {
            text-decoration: underline;
        }

        .separator {
            color: white;
        }

        .social-media {
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
        }

        .social-media a {
            display: flex;
            align-items: center;
            gap: 5px;
            color: white;
            font-size: 10px;
            text-decoration: none;
        }

        .social-media svg {
            width: 13px;
            height: 13px;
            fill: #080808;
        }

        .login-error {
            background: rgba(255, 220, 220, 0.9);
            color: #8b1717;
            padding: 8px;
            border-radius: 8px;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .success-message {
            background: rgba(220, 255, 220, 0.9);
            color: #185c28;
            padding: 8px;
            border-radius: 8px;
            font-size: 11px;
            margin-bottom: 10px;
        }

        .captcha-label {
            display: block;
            text-align: center;
            font-size: 12px;
            margin-bottom: 6px;
        }
        
        .captcha-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .captcha-row img {
            width: 240px;
            max-width: calc(100% - 52px);
            height: auto;
            border-radius: 8px;
        }
        .captcha-refresh {
            width: 42px;
            height: 42px;
            border: 1px solid #d59c9d;
            border-radius: 10px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 24px;
        }
        .captcha-refresh:disabled { opacity: .5; }
        .captcha-input input { text-transform: uppercase; letter-spacing: 2px; }
        .captcha-input input::placeholder { text-transform: none; letter-spacing: normal; }

        @media (max-width: 500px) {
            .login-content {
                max-width: 330px;
            }

            .logo {
                width: 100px;
                height: 100px;
            }

            h1 {
                font-size: 17px;
            }
        }
    
        /* Penyesuaian tata letak tanpa mengganti desain asli */
        .login-container { padding: 14px 20px; }
        .logo { width: 120px; height: 120px; margin: 0 auto 8px; }
        h1 { margin-bottom: 14px; }
        .captcha-label { text-align: left; margin: 2px 0 6px; }
        .captcha-row { position: relative; width: 100%; height: 76px; background: #f4dddd; border-radius: 13px; margin-bottom: 10px; padding: 5px 38px 5px 8px; }
        .captcha-row img { width: 240px; max-width: 100%; height: 65px; object-fit: contain; }
        .captcha-refresh { position: absolute; top: 7px; right: 7px; width: 29px; height: 29px; border-radius: 50%; background: #fff4f4; color: #852526; font-size: 20px; }
        .social-media { margin-top: 16px; }
        .input-group input:-webkit-autofill { -webkit-box-shadow: 0 0 0 1000px #d59c9d inset; -webkit-text-fill-color: #222; }
        @media (max-height: 650px), (max-width: 500px) {
            .logo { width: 90px; height: 90px; }
            .social-media { margin-top: 12px; }
        }

        /* Ukuran akhir login */
        .login-content { max-width: 340px; }
        .logo { width: 165px; height: 165px; margin: 0 auto 8px; }
        h1 { font-size: 18px; margin-bottom: 12px; }
        .input-group { height: 36px; margin-bottom: 8px; border-radius: 11px; }
        .captcha-label { font-size: 11px; margin-bottom: 5px; }
        .captcha-row { height: 65px; margin-bottom: 8px; }
        .captcha-row img { width: 100%; height: 100%; object-fit: contain; }
        .captcha-refresh { width: 28px; height: 28px; font-size: 18px; }
        .login-button { width: 55%; height: 32px; }
        .extra-links { margin-top: 8px; }
        .social-media { margin-top: 12px; }
        @media (max-width: 500px) {
            .login-content { max-width: 300px; }
            .logo { width: 130px; height: 130px; }
            h1 { font-size: 16px; }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-content">

            <!-- Logo -->
            <div class="logo">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo Direct Action Movement"
                >
            </div>

            <!-- Judul -->
            <h1>DIRECT ACTION MOVEMENT</h1>

            <!-- Pesan berhasil register -->
            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Pesan kesalahan login -->
            @if (session('login_error'))
                <div class="login-error">
                    {{ session('login_error') }}
                </div>
            @endif

            <!-- Error validasi -->
            @if ($errors->any())
                <div class="login-error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Form Login -->
            <form method="POST" action="{{ route('login.process') }}">

                @csrf

                <!-- Email atau Nomor HP -->
                <div class="input-group">

                    <div class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke-width="2">
                            <rect x="3" y="5" width="18" height="14"
                                  rx="2"/>
                            <path d="m3 7 9 7 9-7"/>
                        </svg>
                    </div>

                    <input
                        type="text"
                        name="identifier"
                        placeholder="Email or Phone Number"
                        value="{{ old('identifier') }}"
                        autocomplete="username"
                        required
                    >

                </div>

                <!-- Password -->
                <div class="input-group">

                    <div class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke-width="2.5">
                            <circle cx="12" cy="8" r="3"/>
                            <path d="M12 11v10m0-5h4m-4 3h3"/>
                        </svg>
                    </div>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                        aria-label="Tampilkan password"
                    >
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor"
                             stroke-width="2">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>

                </div>

                <!-- Verifikasi keamanan -->
                <label class="captcha-label" for="captcha">Verifikasi keamanan</label>
                <div class="captcha-row">
                    <img id="captcha-image" src="{{ route('captcha') }}?v={{ uniqid() }}"
                         alt="Kode CAPTCHA enam karakter" width="240" height="65">
                    <button type="button" id="captcha-refresh" class="captcha-refresh"
                            onclick="refreshCaptcha()" aria-label="Perbarui kode CAPTCHA" title="Perbarui kode">&#8635;</button>
                </div>
                <div class="input-group captcha-input">
                    <input type="text" id="captcha" name="captcha"
                           placeholder="Masukkan kode verifikasi" maxlength="6"
                           minlength="6" autocomplete="off" spellcheck="false" required>
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="login-button">
                    Login
                </button>

            </form>

            <!-- Register dan Forgot Password -->
            <div class="extra-links">

                <a href="{{ url('/register') }}">Register</a>

                <span class="separator">|</span>

                <a href="{{ url('/reset-password') }}">
                    Forgot Password?
                </a>

            </div>

            <!-- Media Sosial -->
            <div class="social-media">

                <a href="#">
                    <svg viewBox="0 0 24 24">
                        <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7zm5 3a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.5-3a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3z"/>
                    </svg>
                    @Directactionmovmet
                </a>

                <a href="#">
                    <svg viewBox="0 0 24 24">
                        <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7z"/>
                        <path d="M10 8v8l7-4-7-4z"/>
                    </svg>
                    @Directactionmovmet
                </a>

            </div>

        </div>

    </div>

    <script>
        function refreshCaptcha() {
            const image = document.getElementById('captcha-image');
            const button = document.getElementById('captcha-refresh');
            const input = document.getElementById('captcha');
            button.disabled = true;
            input.value = '';
            image.onload = image.onerror = function () {
                button.disabled = false;
            };
            image.src = @json(route('captcha')) + '?v=' + Date.now();
        }

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) refreshCaptcha();
        });

        function togglePassword() {
            const password = document.getElementById("password");

            if (password.type === "password") {
                password.type = "text";
            } else {
                password.type = "password";
            }
        }
    </script>

</body>
</html>