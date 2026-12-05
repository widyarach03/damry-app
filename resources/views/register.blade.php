<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Direct Action Movement</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background:
                radial-gradient(
                    circle at 10% 55%,
                    #351d1d 0%,
                    transparent 35%
                ),
                linear-gradient(
                    115deg,
                    #c92e32,
                    #682526,
                    #b72c30
                );
            padding: 25px 15px;
        }

        .register-container {
            width: 100%;
            max-width: 450px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .logo {
            width: 110px;
            height: 110px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        h2 {
            color: white;
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .register-form {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .input-box {
            width: 100%;
            max-width: 225px;
            height: 43px;
            background: rgba(255, 220, 220, 0.65);
            border-radius: 15px;
            display: flex;
            align-items: center;
            padding: 0 12px;
        }

        .input-box input {
            width: 100%;
            min-width: 0;
            height: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #222;
            font-size: 12px;
            padding-left: 7px;
        }

        .input-box input::placeholder {
            color: #242020;
            opacity: 1;
        }

        .input-icon {
            font-size: 17px;
            color: #171717;
        }

        .toggle-password {
            cursor: pointer;
            font-size: 15px;
            color: #171717;
            border: none;
            background: transparent;
        }

        /* PERSYARATAN PASSWORD */
        .password-rules {
            width: 100%;
            max-width: 225px;
            color: white;
            font-size: 10px;
            text-align: left;
            line-height: 1.8;
            margin-top: -5px;
            padding: 0 5px;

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
            font-size: 10px;
            font-weight: 600;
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
            max-width: 225px;
            font-size: 10px;
            text-align: left;
            margin-top: -6px;
            padding: 0 5px;
            display: none;
        }

        .confirm-message.valid {
            color: #90ee90;
        }

        .confirm-message.invalid {
            color: #ffd1d1;
        }

        .register-btn {
            width: 125px;
            height: 36px;
            margin-top: 3px;
            border: none;
            border-radius: 25px;
            background: #e99a9a;
            color: #222;
            font-size: 12px;
            cursor: pointer;
            transition: 0.3s;
        }

        .register-btn:hover {
            background: #ffc0c0;
            transform: scale(1.04);
        }

        .login-link {
            margin-top: 15px;
            color: white;
            font-size: 12px;
            text-align: center;
        }

        .login-link a {
            color: #ffc1c1;
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .error-message {
            width: 100%;
            max-width: 280px;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 10px;
            background: rgba(255, 220, 220, 0.85);
            color: #8b1717;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .register-container {
                max-width: 100%;
            }

            .input-box,
            .password-rules,
            .confirm-message {
                max-width: 280px;
            }
        }
    </style>
</head>

<body>

    <div class="register-container">

        <img src="{{ asset('images/logo.png') }}"
             alt="Direct Action Movement Logo"
             class="logo">

        <h2>Register</h2>

        {{-- PESAN ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- FORM REGISTER --}}
        <form class="register-form"
              method="POST"
              action="{{ route('register.store') }}"
              onsubmit="return checkPassword()">

            @csrf

            <div class="input-box">
                <span class="input-icon">♙</span>

                <input type="text"
                       name="name"
                       placeholder="Nama lengkap"
                       value="{{ old('name') }}"
                       maxlength="255"
                       required>
            </div>

            <div class="input-box">
                <span class="input-icon">▯</span>

                <input type="tel"
                       name="phone"
                       placeholder="Phone number"
                       value="{{ old('phone') }}"
                       maxlength="20"
                       required>
            </div>

            <div class="input-box">
                <span class="input-icon">✉</span>

                <input type="email"
                       name="email"
                       placeholder="Email"
                       value="{{ old('email') }}"
                       maxlength="255"
                       required>
            </div>

            {{-- INPUT PASSWORD --}}
            <div class="input-box" id="passwordBox">
                <span class="input-icon">⚿</span>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Password"
                       minlength="8"
                       autocomplete="new-password"
                       aria-describedby="passwordRules"
                       required>

                <button type="button"
                        class="toggle-password"
                        aria-label="Tampilkan password"
                        onclick="togglePassword('password', this)">
                    ◉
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
                <span class="input-icon">⚿</span>

                <input type="password"
                       id="confirmPassword"
                       name="password_confirmation"
                       placeholder="Confirm Password"
                       minlength="8"
                       autocomplete="new-password"
                       aria-describedby="confirmMessage"
                       required>

                <button type="button"
                        class="toggle-password"
                        aria-label="Tampilkan konfirmasi password"
                        onclick="togglePassword('confirmPassword', this)">
                    ◉
                </button>
            </div>

            {{-- INDIKATOR KESESUAIAN PASSWORD --}}
            <div id="confirmMessage"
                 class="confirm-message"
                 aria-live="polite">
            </div>

            <button type="submit" class="register-btn">
                Register
            </button>

        </form>

        <p class="login-link">
            Already have an account?
            <a href="{{ url('/login') }}">Login</a>
        </p>

    </div>

    <script>
        const passwordInput =
            document.getElementById('password');

        const confirmInput =
            document.getElementById('confirmPassword');

        const passwordRules =
            document.getElementById('passwordRules');

        const passwordBox =
            document.getElementById('passwordBox');

        // Menampilkan dan menyembunyikan password
        function togglePassword(id, element) {

            const input = document.getElementById(id);

            if (input.type === "password") {
                input.type = "text";
                element.setAttribute(
                    'aria-label',
                    'Sembunyikan password'
                );
            } else {
                input.type = "password";
                element.setAttribute(
                    'aria-label',
                    'Tampilkan password'
                );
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

        // Mengubah warna dan tanda persyaratan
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

                alert('Password dan Confirm Password tidak sama!');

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