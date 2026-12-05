<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Direct Action Movement</title>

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
            overflow: hidden;
        }

        .loading-container {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;

            /* Background gradasi merah marun */
            background:
                radial-gradient(
                    ellipse at 5% 5%,
                    #c9272c 0%,
                    transparent 38%
                ),
                radial-gradient(
                    ellipse at 95% 10%,
                    #a92b2e 0%,
                    transparent 38%
                ),
                radial-gradient(
                    ellipse at 50% 100%,
                    #d52b30 0%,
                    transparent 48%
                ),
                radial-gradient(
                    ellipse at 50% 0%,
                    #4e2527 0%,
                    transparent 42%
                ),
                radial-gradient(
                    ellipse at 0% 100%,
                    #542526 0%,
                    transparent 42%
                ),
                radial-gradient(
                    ellipse at 100% 100%,
                    #572526 0%,
                    transparent 42%
                ),
                #8e292c;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            color: white;
            text-align: center;
            padding: 20px;
        }

        /* Logo Direct Action Movement */
        .logo {
            width: 215px;
            height: 215px;
            margin-bottom: 35px;

            display: flex;
            justify-content: center;
            align-items: center;

            animation: putar 1.5s ease-in-out 1;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        /* Animasi logo berputar satu kali */
        @keyframes putar {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Judul */
        h1 {
            font-size: 46px;
            font-weight: 400;
            margin-bottom: 17px;
        }

        /* Subjudul */
        p {
            font-size: 22px;
            font-weight: 600;
        }

        /* Tampilan HP */
        @media (max-width: 500px) {
            .logo {
                width: 155px;
                height: 155px;
                margin-bottom: 25px;
            }

            h1 {
                font-size: 28px;
            }

            p {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <div class="loading-container">

        <div class="logo">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo Direct Action Movement"
            >
        </div>

        <h1>Direct action Movement</h1>

        <p>Komunitas Baca Buku Gratis</p>

    </div>

    <script>
    setTimeout(function () {
        window.location.href = "{{ route('beranda') }}";
        }, 3000);
    </script>

</body>
</html>