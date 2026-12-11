<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background-color: #FFF9ED;
            background-image: radial-gradient(#F2C9C9 1.5px, transparent 1.5px);
            background-size: 25px 25px;
            font-family: Arial, sans-serif;
            color: #76504B;
        }

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
        }

        .register-card {
            width: 100%;
            max-width: 1000px;
            background: #FFFFFF;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(174, 119, 105, 0.15);
        }

        .brand-section {
            min-height: 650px;
            background: #FFF0C9;
            padding: 55px 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .brand-content {
            position: relative;
            z-index: 2;
            max-width: 360px;
        }

        .brand-icon {
            font-size: 65px;
            margin-bottom: 15px;
        }

        .brand-title {
            color: #A96668;
            font-size: 38px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .brand-tagline {
            color: #A98772;
            font-size: 14px;
        }

        .brand-decoration {
            background-color: #FFE5E5;
            background-image: radial-gradient(#F2C5C5 2px, transparent 2px);
            background-size: 18px 18px;
            border-radius: 25px;
            padding: 28px;
            margin: 35px 0 28px;
        }

        .brand-decoration span {
            font-size: 65px;
        }

        .brand-heading {
            color: #93645C;
            font-size: 25px;
            font-weight: 800;
        }

        .brand-description {
            color: #A98772;
            font-size: 14px;
            line-height: 1.7;
            margin-top: 12px;
        }

        .brand-footer {
            color: #B58C7B;
            font-size: 12px;
            margin-top: 35px;
        }

        .decoration-circle {
            position: absolute;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: #F8DADA;
            opacity: 0.6;
        }

        .circle-top {
            top: -55px;
            left: -45px;
        }

        .circle-bottom {
            bottom: -60px;
            right: -45px;
            width: 160px;
            height: 160px;
        }

        .form-section {
            padding: 55px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-label-custom {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #76504B;
            margin-bottom: 8px;
        }

        .form-control-custom {
            width: 100%;
            min-height: 48px;
            border: 1px solid #F0D8D3;
            border-radius: 12px;
            background: #FFFCF8;
            padding: 11px 15px;
            font-size: 14px;
            color: #76504B;
        }

        .form-control-custom:focus {
            border-color: #D99A9D;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(248, 218, 218, 0.65);
            outline: none;
        }

        .form-control-custom::placeholder {
            color: #B9A29B;
        }

        .register-button {
            width: 100%;
            border: none;
            border-radius: 12px;
            background: #D99599;
            color: white;
            font-size: 14px;
            font-weight: 800;
            padding: 14px;
            transition: 0.2s;
        }

        .register-button:hover {
            background: #C77F83;
        }

        .login-link {
            color: #C77F83;
            font-weight: 800;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        .error-message {
            color: #DC3545;
            font-size: 12px;
            margin-top: 6px;
        }

        @media (max-width: 767px) {
            .register-wrapper {
                padding: 20px 12px;
            }

            .brand-section {
                min-height: auto;
                padding: 40px 25px;
            }

            .brand-icon {
                font-size: 48px;
            }

            .brand-title {
                font-size: 30px;
            }

            .brand-decoration {
                margin: 22px 0;
                padding: 18px;
            }

            .brand-decoration span {
                font-size: 45px;
            }

            .brand-heading {
                font-size: 21px;
            }

            .brand-footer {
                margin-top: 20px;
            }

            .form-section {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    <div class="register-card">

        <div class="row g-0">

            <!-- BAGIAN KIRI: FORM REGISTER -->
            <div class="col-md-6">

                <div class="form-section h-100">

                    <div class="mb-4">

                        <span class="badge rounded-pill px-3 py-2 mb-3"
                              style="background:#FFF0C9; color:#A96668;">
                            🍓 CREATE YOUR ACCOUNT!
                        </span>

                        <h2 class="fw-bold mb-2"
                            style="color:#76504B; font-size:30px;">
                            Create Account!
                        </h2>

                        <p class="small mb-0" style="color:#A98B82;">
                            Daftar dan mulai perjalanan manismu bersama SnackMart.
                        </p>

                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- NAMA -->
                        <div class="mb-3">

                            <label for="name" class="form-label-custom">
                                Full Name
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Masukkan nama lengkap"
                                class="form-control-custom"
                            >

                            @error('name')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                        </div>

                        <!-- EMAIL -->
                        <div class="mb-3">

                            <label for="email" class="form-label-custom">
                                Email Address
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="Masukkan email kamu"
                                class="form-control-custom"
                            >

                            @error('email')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                        </div>

                        <!-- PASSWORD -->
                        <div class="mb-3">

                            <label for="password" class="form-label-custom">
                                Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="new-password"
                                placeholder="Buat password"
                                class="form-control-custom"
                            >

                            @error('password')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                        </div>

                        <!-- KONFIRMASI PASSWORD -->
                        <div class="mb-4">

                            <label for="password_confirmation"
                                   class="form-label-custom">
                                Confirm Password
                            </label>

                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                                placeholder="Masukkan ulang password"
                                class="form-control-custom"
                            >

                            @error('password_confirmation')
                                <div class="error-message">{{ $message }}</div>
                            @enderror

                        </div>

                        <!-- TOMBOL REGISTER -->
                        <button type="submit" class="register-button">
                            CREATE ACCOUNT ♡
                        </button>

                    </form>

                    <!-- LINK LOGIN -->
                    <div class="text-center mt-4">

                        <p class="small mb-3" style="color:#987A70;">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="login-link">
                                Login sekarang
                            </a>
                        </p>

                        <p class="small mb-0" style="color:#B99A91; font-size:11px;">
                            © 2026 SnackMart · Sweet Bites, Happy Days 🍓
                        </p>

                    </div>

                </div>

            </div>

            <!-- BAGIAN KANAN: IDENTITAS SNACKMART -->
            <div class="col-md-6">

                <div class="brand-section h-100">

                    <div class="decoration-circle circle-top"></div>
                    <div class="decoration-circle circle-bottom"></div>

                    <div class="brand-content">

                        <div class="brand-icon">🍪</div>

                        <h1 class="brand-title">
                            SnackMart
                        </h1>

                        <p class="brand-tagline">
                            Sweet Bites, Happy Days
                        </p>

                        <div class="brand-decoration">
                            <span>🧁🍓🍩</span>
                        </div>

                        <h2 class="brand-heading">
                            Join Our Sweet Corner!
                        </h2>

                        <p class="brand-description">
                            Buat akun SnackMart sekarang dan temukan
                            berbagai camilan favoritmu!
                        </p>

                        <p class="brand-footer">
                            A little sweetness makes every day better ♡
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>