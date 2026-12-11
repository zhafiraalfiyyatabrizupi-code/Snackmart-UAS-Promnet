<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Profil Saya - SnackMart</title>

    <!-- Bootstrap 5 -->
    @vite('resources/js/app.js')

    <style>
        body {
            min-height: 100vh;
            background-color: #FFF9ED;
            background-image: radial-gradient(#F2C9C9 1px, transparent 1px);
            background-size: 25px 25px;
            color: #76504B;
        }

        .snack-navbar {
            background-color: white;
            border-bottom: 1px solid #F3E2D9;
        }

        .snack-brand {
            color: #A96668;
            text-decoration: none;
        }

        .snack-brand:hover {
            color: #C77F83;
        }

        .snack-card {
            background-color: white;
            border: 1px solid #F5E6DF;
            border-radius: 24px;
            box-shadow: 0 8px 25px rgba(174, 119, 105, 0.10);
        }

        .profile-heading {
            background-color: #FFF0C9;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 8px 25px rgba(174, 119, 105, 0.10);
        }

        .profile-title {
            color: #93645C;
            font-weight: 800;
        }

        .text-soft {
            color: #A98772;
        }

        .profile-user {
            background-color: #FFF0C9;
            color: #A96668;
            padding: 10px 16px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
        }

        .profile-card input:not([type="checkbox"]):not([type="radio"]),
        .profile-card select,
        .profile-card textarea {
            border: 1px solid #F3D8D8;
            border-radius: 10px;
            padding: 10px 12px;
            color: #76504B;
            width: 100%;
            max-width: 100%;
        }

        .profile-card input:focus,
        .profile-card select:focus,
        .profile-card textarea:focus {
            border-color: #D99599;
            outline: none;
            box-shadow: 0 0 0 3px rgba(217, 149, 153, 0.15);
        }

        .profile-card label {
            color: #93645C;
            font-weight: 600;
        }

        .profile-card h2 {
            color: #93645C;
        }

        .profile-card button[type="submit"] {
            background-color: #D99599;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 700;
            transition: 0.2s;
        }

        .profile-card button[type="submit"]:hover {
            background-color: #C77F83;
        }

        .danger-card button[type="submit"] {
            background-color: #C16D73;
        }

        .danger-card button[type="submit"]:hover {
            background-color: #A94F59;
        }

        .profile-footer {
            border-top: 1px solid #F0D8D3;
            color: #B99A91;
        }

        @media (max-width: 576px) {
            .profile-heading {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar snack-navbar py-3">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">

            <a href="{{ route('dashboard') }}"
               class="snack-brand d-flex align-items-center gap-3 text-decoration-none">

                <span class="fs-2">🍪</span>

                <div>
                    <h1 class="h4 fw-bold mb-0">SnackMart</h1>
                    <p class="small text-soft mb-0">
                        Sweet Bites, Happy Days
                    </p>
                </div>

            </a>

            <div class="d-flex flex-wrap align-items-center gap-3">

                <a href="{{ route('dashboard') }}"
                   class="text-decoration-none small fw-semibold"
                   style="color: #987A70;">
                    ← Kembali
                </a>

                <div class="profile-user">
                    👤 {{ Auth::user()->name }}
                </div>

            </div>

        </div>
    </nav>


    <!-- KONTEN PROFIL -->
    <main class="container py-5" style="max-width: 1050px;">

        <!-- JUDUL -->
        <section class="profile-heading mb-4">

            <span class="fs-1">🍓</span>

            <h2 class="h3 profile-title mt-3">
                Profil Saya
            </h2>

            <p class="small text-soft mt-2 mb-0">
                Kelola informasi akun dan keamanan belanjamu di SnackMart.
            </p>

        </section>


        <!-- INFORMASI PROFIL -->
        <section class="snack-card p-4 p-md-5 mb-4">

            <div class="d-flex align-items-center gap-3 mb-4">

                <span class="fs-2">👤</span>

                <div>
                    <h2 class="h5 profile-title mb-1">
                        Informasi Profil
                    </h2>

                    <p class="small text-soft mb-0">
                        Perbarui nama dan alamat email akunmu.
                    </p>
                </div>

            </div>

            <div class="profile-card">
                @include('profile.partials.update-profile-information-form')
            </div>

        </section>


        <!-- UBAH PASSWORD -->
        <section class="snack-card p-4 p-md-5 mb-4">

            <div class="d-flex align-items-center gap-3 mb-4">

                <span class="fs-2">🔒</span>

                <div>
                    <h2 class="h5 profile-title mb-1">
                        Keamanan Akun
                    </h2>

                    <p class="small text-soft mb-0">
                        Ubah password untuk menjaga keamanan akunmu.
                    </p>
                </div>

            </div>

            <div class="profile-card">
                @include('profile.partials.update-password-form')
            </div>

        </section>


        <!-- HAPUS AKUN -->
        <section class="snack-card p-4 p-md-5 mb-4">

            <div class="d-flex align-items-center gap-3 mb-4">

                <span class="fs-2">⚠️</span>

                <div>
                    <h2 class="h5 profile-title mb-1">
                        Pengaturan Akun
                    </h2>

                    <p class="small text-soft mb-0">
                        Penghapusan akun bersifat permanen.
                    </p>
                </div>

            </div>

            <div class="profile-card danger-card">
                @include('profile.partials.delete-user-form')
            </div>

        </section>


        <!-- FOOTER -->
        <footer class="profile-footer text-center py-4 mt-5">

            <p class="small mb-0">
                ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
            </p>

        </footer>

    </main>

</body>
</html>