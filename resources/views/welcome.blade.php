<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SnackMart - Sweet Bites, Happy Days</title>

    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .welcome-card {
            background: white;
            border: 1px solid #F3E3DC;
            border-radius: 24px;
            padding: 45px;
            box-shadow: 0 5px 20px rgba(104, 77, 74, 0.08);
        }

        .brand {
            color: #C77F83;
            font-weight: 800;
        }

        .btn-snack {
            background-color: #C77F83;
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
        }

        .btn-snack:hover {
            background-color: #A9656B;
            color: white;
        }
    </style>
</head>

<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="welcome-card text-center w-100" style="max-width: 600px;">

        <h1 class="brand mb-3">🍓 SnackMart</h1>

        <h2 class="fw-bold mb-3">
            Sweet Bites, Happy Days!
        </h2>

        <p class="text-secondary mb-4">
            Selamat datang di SnackMart. Temukan berbagai pilihan
            camilan favoritmu dengan mudah dan praktis.
        </p>

        <div class="d-flex justify-content-center gap-3 flex-wrap">

            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-snack">
                    Login
                </a>
            @endif

            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-outline-secondary">
                    Register
                </a>
            @endif

        </div>

        <p class="text-secondary small mt-4 mb-0">
            © 2026 SnackMart · Sweet Bites, Happy Days 🍓
        </p>

    </div>
</div>

</body>
</html>