<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .reset-card {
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

    <div class="reset-card w-100" style="max-width: 480px;">

        <div class="text-center mb-4">
            <h2 class="brand">🍓 SnackMart</h2>
            <h5 class="fw-bold mt-3">Atur Ulang Password</h5>
            <p class="text-secondary small">
                Silakan buat password baru untuk akunmu.
            </p>
        </div>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                    Email
                </label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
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

            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">
                    Password Baru
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    required
                    autocomplete="new-password"
                >

                @error('password')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label fw-semibold">
                    Konfirmasi Password
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    class="form-control @error('password_confirmation') is-invalid @enderror"
                    required
                    autocomplete="new-password"
                >

                @error('password_confirmation')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-snack">
                    Reset Password
                </button>
            </div>

        </form>

    </div>

</div>

</body>
</html>