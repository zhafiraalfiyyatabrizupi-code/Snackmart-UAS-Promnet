<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .forgot-card {
            background-color: white;
            border: 1px solid #F3E3DC;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 4px 15px rgba(104, 77, 74, 0.07);
        }

        .brand {
            color: #C77F83;
            font-weight: 800;
        }

        .btn-snack {
            background-color: #C77F83;
            color: white;
        }

        .btn-snack:hover {
            background-color: #A9656B;
            color: white;
        }

        .alert-snack {
            background-color: #FCE8E8;
            color: #805B55;
            border: 1px solid #F3D5D5;
        }
    </style>
</head>

<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

    <div class="forgot-card w-100" style="max-width: 480px;">

        <div class="text-center mb-4">
            <h2 class="brand">🍓 SnackMart</h2>
            <h5 class="fw-bold mt-3">Lupa Password?</h5>
        </div>

        <p class="text-secondary small mb-4">
            Tidak masalah! Masukkan alamat email yang terdaftar.
            Kami akan mengirimkan tautan untuk mengatur ulang password.
        </p>

        @if (session('status'))
            <div class="alert alert-snack small" role="alert">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    required
                    autofocus
                    autocomplete="username"
                >

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-snack">
                    Kirim Tautan Reset Password
                </button>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('login') }}" class="text-decoration-none" style="color: #B87578;">
                    Kembali ke Login
                </a>
            </div>

        </form>

    </div>

</div>

</body>
</html>