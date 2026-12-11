<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .verify-card {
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

    <div class="verify-card w-100" style="max-width: 500px;">

        <div class="text-center mb-4">
            <h2 class="brand">🍓 SnackMart</h2>
            <h5 class="fw-bold mt-3">Verifikasi Email</h5>
        </div>

        <p class="text-secondary small mb-4">
            Terima kasih sudah mendaftar! Sebelum mulai menggunakan akun,
            silakan verifikasi alamat email melalui tautan yang telah kami kirimkan.
            Jika belum menerima email, kamu bisa meminta pengiriman ulang.
        </p>

        @if (session('status') == 'verification-link-sent')
            <div class="alert alert-snack small" role="alert">
                Tautan verifikasi baru telah dikirim ke alamat email yang kamu daftarkan.
            </div>
        @endif

        <div class="d-flex flex-column gap-3 mt-4">

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf

                <div class="d-grid">
                    <button type="submit" class="btn btn-snack">
                        Kirim Ulang Email Verifikasi
                    </button>
                </div>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <div class="text-center">
                    <button
                        type="submit"
                        class="btn btn-link text-secondary text-decoration-none"
                    >
                        Logout
                    </button>
                </div>
            </form>

        </div>

    </div>

</div>

</body>
</html>