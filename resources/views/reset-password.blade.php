<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Direct Action Movement</title>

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
            padding: 10px 15px;
            margin-bottom: 16px;
            text-align: center;
        }

        .warning-icon {
            font-size: 19px;
            margin-bottom: 7px;
        }

        .warning-box p {
            font-size: 12px;
            line-height: 15px;
            color: #eeeeee;
            text-align: left;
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

        .input-box span {
            font-size: 17px;
            margin-right: 7px;
        }

        .input-box input {
            width: 100%;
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

        .reset-button {
            width: 120px;
            height: 28px;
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
    </style>
</head>

<body>

    <div class="reset-container">

        <img src="{{ asset('images/logo.png') }}"
             alt="Logo DAM"
             class="logo">

        <h2>Reset Password</h2>

        <div class="warning-box">

            <div class="warning-icon">⚠️</div>

            <p>
                Untuk melakukan Reset Password, Anda
                harus memberitahukan beberapa data
                dasar, yang Anda daftarkan ke akun Anda.
            </p>

        </div>

        @if ($errors->any())
            <div class="error-box">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">

            @csrf

            <div class="input-box">
                <span>♙</span>

                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Nama lengkap"
                       required>
            </div>

            <div class="input-box">
                <span>▯</span>

                <input type="tel"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Phone number"
                       required>
            </div>

            <div class="input-box">
                <span>✉</span>

                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Email"
                       required>
            </div>

            <button type="submit" class="reset-button">
                Reset Pass
            </button>

        </form>

        <a href="{{ url('/beranda') }}" class="back-link">
            ← | Back to dashboard
        </a>

    </div>

</body>
</html>