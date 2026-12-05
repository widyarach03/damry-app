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
            max-width: 450px;
            text-align: center;
            padding: 20px 0;
        }

        .logo {
            width: 150px;
            height: 150px;
            object-fit: contain;
            margin-bottom: 22px;
        }

        h2 {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .success-box {
            width: 100%;
            background: rgba(65, 15, 17, 0.85);
            border-radius: 15px;
            padding: 15px;
            text-align: left;
        }

        .success-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        .success-box p {
            font-size: 12px;
            line-height: 1.6;
            color: white;
            font-weight: 500;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 14px;
            text-decoration: none;
            color: #111111;
            font-size: 13px;
            transition: 0.3s;
        }

        .back-link svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .back-link:hover {
            color: white;
        }

        /* RESPONSIVE HP */
        @media (max-width: 600px) {

            .reset-container {
                max-width: 350px;
            }

            .logo {
                width: 120px;
                height: 120px;
                margin-bottom: 18px;
            }

            h2 {
                font-size: 22px;
            }

            .success-box {
                padding: 13px;
                border-radius: 13px;
            }

            .success-title {
                font-size: 11px;
                margin-bottom: 14px;
            }

            .success-box p {
                font-size: 11px;
            }

            .back-link {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <div class="reset-container">

        <img src="{{ asset('images/logo.png') }}"
             alt="Logo DAM"
             class="logo">

        <h2>Reset Password</h2>

        <div class="success-box">

            <div class="success-title">
                Permintaan Reset Kata Sandi!
            </div>

            <p>
                Jika data akun Anda sesuai, link reset password
                akan dikirimkan ke email yang terdaftar.
                Silakan periksa kotak masuk atau folder spam
                pada email Anda. Masa aktif link reset password
                adalah 60 menit terhitung sejak permintaan
                reset password dilakukan.
            </p>

        </div>

        <a href="{{ url('/beranda') }}" class="back-link">

            <svg viewBox="0 0 24 24">
                <path d="M19 12H5"/>
                <path d="M12 5l-7 7 7 7"/>
            </svg>

            <span>|</span>

            Back to dashboard

        </a>

    </div>

</body>
</html>