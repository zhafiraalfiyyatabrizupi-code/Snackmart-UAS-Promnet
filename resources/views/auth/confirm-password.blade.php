<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Password - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .confirm-card {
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
    </style>
</head>

<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">

    <div class="confirm-card w-100" style="max-width: 450px;">

        <div class="text-center mb-4">
            <h2 class="brand">🍓 SnackMart</h2>
            <h5 class="fw-bold mt-3">Konfirmasi Password</h5>
        </div>

        <p class="text-secondary small mb-4">
            Area ini memerlukan keamanan tambahan.
            Silakan konfirmasi password sebelum melanjutkan.
        </p>

        <form method="POST" action="{{ route('password.confirm') }}">
            @csrf

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                    Password
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                    autocomplete="current-password"
                    autofocus
                >

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-snack">
                    Konfirmasi
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>