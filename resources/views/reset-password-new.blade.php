<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Baru - Direct Action Movement</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Century Gothic', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: radial-gradient(
                circle at center,
                #c92c30 0%,
                #a52227 50%,
                #431b1d 100%
            );
            color: white;
            padding: 20px;
        }

        .reset-container {
            width: 100%;
            max-width: 290px;
            text-align: center;
            padding: 20px 0;
        }

        .logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        h2 {
            font-size: 22px;
            font-weight: bold;
            margin-bottom: 14px;
        }

        .warning-box {
            background: rgba(65, 15, 17, 0.85);
            border-radius: 13px;
            padding: 12px 15px;
            margin-bottom: 16px;
        }

        .warning-box p {
            font-size: 12px;
            line-height: 1.5;
            color: white;
        }

        .input-box {
            width: 100%;
            height: 41px;
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.58);
            border-radius: 14px;
            margin-bottom: 10px;
            padding: 0 10px;
            color: #151515;
        }

        .input-box input {
            width: 100%;
            min-width: 0;
            border: none;
            outline: none;
            background: transparent;
            font-size: 12px;
            color: #151515;
        }

        .input-box input::placeholder {
            color: #242424;
            opacity: 1;
        }

        /* PERSYARATAN PASSWORD */
        .password-rules {
            width: 100%;
            text-align: left;
            font-size: 11px;
            line-height: 1.8;
            padding: 0 5px;
            margin-top: -3px;
            margin-bottom: 12px;

            /* Disembunyikan secara default */
            display: none;
        }

        /* Muncul ketika kolom password aktif */
        .password-rules.show {
            display: block;
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-4px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .rules-title {
            font-size: 11px;
            font-weight: bold;
            color: white;
            margin-bottom: 3px;
        }

        .password-rules .invalid {
            color: #ffd1d1;
        }

        .password-rules .valid {
            color: #90ee90;
        }

        /* KONFIRMASI PASSWORD */
        .confirm-message {
            width: 100%;
            text-align: left;
            font-size: 11px;
            padding: 0 5px;
            margin-top: -4px;
            margin-bottom: 10px;
            display: none;
        }

        .confirm-message.valid {
            color: #90ee90;
        }

        .confirm-message.invalid {
            color: #ffd1d1;
        }

        .reset-button {
            width: 150px;
            height: 32px;
            border: none;
            border-radius: 20px;
            background: #e9b2b5;
            color: #181818;
            font-size: 11px;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.3s;
        }

        .reset-button:hover {
            background: white;
            transform: scale(1.04);
        }

        .back-link {
            display: inline-block;
            margin-top: 12px;
            text-decoration: none;
            color: #111;
            font-size: 12px;
        }

        .back-link:hover {
            color: white;
        }

        .error-box {
            background: #481516;
            border: 1px solid #ffb3b3;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 12px;
            text-align: left;
            font-size: 12px;
            line-height: 1.5;
        }

        .toggle-password {
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 11px;
            color: #333;
            margin-left: 5px;
        }
    </style>
</head>

<body>

    <div class="reset-container">

        <img src="{{ asset('images/logo.png') }}"
             alt="Logo DAM"
             class="logo">

        <h2>Buat Password Baru</h2>

        <div class="warning-box">
            <p>
                Silakan buat password baru untuk akun Anda.
                Pastikan password memenuhi semua persyaratan
                yang telah ditentukan.
            </p>
        </div>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- FORM RESET PASSWORD --}}
        <form method="POST"
              action="{{ route('password.update') }}"
              onsubmit="return checkPassword()">

            @csrf

            <input type="hidden"
                   name="token"
                   value="{{ $token }}">

            {{-- EMAIL --}}
            <div class="input-box">

                <input type="email"
                       name="email"
                       value="{{ old('email', $email) }}"
                       placeholder="Email"
                       required>

            </div>

            {{-- PASSWORD BARU --}}
            <div class="input-box" id="passwordBox">

                <input type="password"
                       name="password"
                       id="password"
                       placeholder="Password baru"
                       minlength="8"
                       autocomplete="new-password"
                       aria-describedby="passwordRules"
                       required>

                <button type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)">
                    Lihat
                </button>

            </div>

            {{-- PERSYARATAN PASSWORD --}}
            <div class="password-rules" id="passwordRules">

                <p class="rules-title">
                    Password harus memenuhi persyaratan:
                </p>

                <p id="rule-length" class="invalid">
                    ✗ Minimal 8 karakter
                </p>

                <p id="rule-lower" class="invalid">
                    ✗ Minimal 1 huruf kecil
                </p>

                <p id="rule-upper" class="invalid">
                    ✗ Minimal 1 huruf kapital
                </p>

                <p id="rule-number" class="invalid">
                    ✗ Minimal 1 angka (0-9)
                </p>

                <p id="rule-symbol" class="invalid">
                    ✗ Minimal 1 simbol (@, #, !, dll.)
                </p>

            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="input-box">

                <input type="password"
                       name="password_confirmation"
                       id="password_confirmation"
                       placeholder="Konfirmasi password"
                       minlength="8"
                       autocomplete="new-password"
                       aria-describedby="confirmMessage"
                       required>

                <button type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)">
                    Lihat
                </button>

            </div>

            {{-- INDIKATOR KONFIRMASI PASSWORD --}}
            <div id="confirmMessage"
                 class="confirm-message"
                 aria-live="polite">
            </div>

            <button type="submit" class="reset-button">
                Simpan Password
            </button>

        </form>

        <a href="{{ route('login') }}" class="back-link">
            ← | Back to login
        </a>

    </div>

    <script>
        const passwordInput =
            document.getElementById('password');

        const confirmInput =
            document.getElementById('password_confirmation');

        const passwordRules =
            document.getElementById('passwordRules');

        const passwordBox =
            document.getElementById('passwordBox');

        // Menampilkan dan menyembunyikan password
        function togglePassword(id, button) {

            const input = document.getElementById(id);

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = 'Tutup';
            } else {
                input.type = 'password';
                button.textContent = 'Lihat';
            }
        }

        // Menampilkan persyaratan password
        function showPasswordRules() {
            passwordRules.classList.add('show');
            validatePassword();
        }

        // Menyembunyikan persyaratan password
        function hidePasswordRules() {
            passwordRules.classList.remove('show');
        }

        // Muncul ketika kolom password aktif
        passwordBox.addEventListener('focusin', function () {
            showPasswordRules();
        });

        // Muncul ketika area password diklik
        passwordBox.addEventListener('click', function () {
            showPasswordRules();
        });

        // Sembunyikan ketika fokus berpindah
        passwordBox.addEventListener('focusout', function (event) {

            if (!passwordBox.contains(event.relatedTarget)) {
                hidePasswordRules();
            }
        });

        // Sembunyikan ketika klik di luar kolom password
        document.addEventListener('click', function (event) {

            if (!passwordBox.contains(event.target)) {
                hidePasswordRules();
            }
        });

        // Mengubah indikator persyaratan password
        function updateRule(id, valid, message) {

            const rule = document.getElementById(id);

            rule.className = valid ? 'valid' : 'invalid';

            rule.textContent =
                (valid ? '✓ ' : '✗ ') + message;
        }

        // Memeriksa persyaratan password
        function validatePassword() {

            const password = passwordInput.value;

            const hasLength = Array.from(password).length >= 8;
            const hasLower = /\p{Ll}/u.test(password);
            const hasUpper = /\p{Lu}/u.test(password);
            const hasNumber = /\p{N}/u.test(password);
            const hasSymbol = /[\p{P}\p{S}\p{Z}]/u.test(password);

            updateRule(
                'rule-length',
                hasLength,
                'Minimal 8 karakter'
            );

            updateRule(
                'rule-lower',
                hasLower,
                'Minimal 1 huruf kecil'
            );

            updateRule(
                'rule-upper',
                hasUpper,
                'Minimal 1 huruf kapital'
            );

            updateRule(
                'rule-number',
                hasNumber,
                'Minimal 1 angka (0-9)'
            );

            updateRule(
                'rule-symbol',
                hasSymbol,
                'Minimal 1 simbol (@, #, !, dll.)'
            );

            return hasLength &&
                   hasLower &&
                   hasUpper &&
                   hasNumber &&
                   hasSymbol;
        }

        // Memeriksa kesamaan password
        function validateConfirmPassword() {

            const password = passwordInput.value;
            const confirmPassword = confirmInput.value;

            const message =
                document.getElementById('confirmMessage');

            if (confirmPassword === '') {
                message.style.display = 'none';
                return false;
            }

            message.style.display = 'block';

            if (password === confirmPassword) {

                message.className = 'confirm-message valid';
                message.textContent = '✓ Password sesuai';

                return true;

            } else {

                message.className = 'confirm-message invalid';
                message.textContent = '✗ Password tidak sesuai';

                return false;
            }
        }

        // Validasi otomatis saat mengetik password
        passwordInput.addEventListener('input', function () {
            showPasswordRules();
            validateConfirmPassword();
        });

        // Validasi otomatis saat mengetik konfirmasi
        confirmInput.addEventListener('input', function () {
            validateConfirmPassword();
        });

        // Validasi sebelum form dikirim
        function checkPassword() {

            if (!validatePassword()) {

                alert('Password belum memenuhi semua persyaratan!');

                passwordInput.focus();
                showPasswordRules();

                return false;
            }

            if (!validateConfirmPassword()) {

                alert('Password dan konfirmasi password tidak sama!');

                confirmInput.focus();

                return false;
            }

            return true;
        }

        // Memeriksa nilai awal
        validatePassword();
        validateConfirmPassword();

    </script>

</body>
</html>