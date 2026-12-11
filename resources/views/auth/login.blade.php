<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - SnackMart</title>

    <!-- Bootstrap 5 -->
    @vite('resources/js/app.js')

    <style>
        body {
            min-height: 100vh;
            background-color: #FFF9ED;
            background-image: radial-gradient(#F2C9C9 1.5px, transparent 1.5px);
            background-size: 25px 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #76504B;
        }

        .login-card {
            width: 100%;
            max-width: 1000px;
            background-color: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(174, 119, 105, 0.13);
        }

        .login-left {
            position: relative;
            background-color: #FFF0C9;
            padding: 45px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            overflow: hidden;
        }

        .decoration-one {
            position: absolute;
            top: 0;
            left: 0;
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background-color: #F8DADA;
            opacity: 0.6;
            transform: translate(-40px, -40px);
        }

        .decoration-two {
            position: absolute;
            bottom: 0;
            right: 0;
            width: 144px;
            height: 144px;
            border-radius: 50%;
            background-color: #F5D5D5;
            opacity: 0.6;
            transform: translate(48px, 48px);
        }

        .login-left-content {
            position: relative;
            z-index: 1;
        }

        .polkadot {
            background-image: radial-gradient(#F2C5C5 2px, transparent 2px);
            background-size: 18px 18px;
            border-radius: 24px;
            background-color: #FFE5E5;
            padding: 28px;
            margin: 35px 0 28px;
        }

        .login-input {
            width: 100%;
            padding: 13px 16px;
            border: 1px solid #F0D8D3;
            border-radius: 12px;
            background-color: #FFFCF8;
            color: #76504B;
            font-size: 14px;
        }

        .login-input:focus {
            border-color: #D99A9D;
            outline: none;
            box-shadow: 0 0 0 3px #F8DADA;
        }

        .login-button {
            width: 100%;
            display: block;
            background-color: #D99599;
            color: white;
            border: none;
            font-weight: bold;
            padding: 14px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(174, 119, 105, 0.15);
            transition: 0.2s ease;
            cursor: pointer;
        }

        .login-button:hover {
            background-color: #C77F83;
        }

        .login-button:active {
            transform: scale(0.98);
        }

        .login-right {
            padding: 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-label {
            color: #76504B;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .text-soft {
            color: #A98B82;
        }

        .login-link {
            color: #C77F83;
            text-decoration: none;
            font-weight: bold;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 767px) {
            .login-left {
                padding: 35px 25px;
            }

            .login-right {
                padding: 30px 24px;
            }

            .login-left h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="row g-0">

            <!-- BAGIAN KIRI -->
            <div class="col-12 col-md-6 login-left">

                <div class="decoration-one"></div>
                <div class="decoration-two"></div>

                <div class="login-left-content">

                    <div class="display-1 mb-4">
                        🍪
                    </div>

                    <h1 class="fw-bold" style="color: #A96668;">
                        SnackMart
                    </h1>

                    <p class="small fw-medium mt-2"
                       style="color: #A98772;">
                        Sweet Bites, Happy Days
                    </p>

                    <div class="polkadot">
                        <div class="display-2">
                            🧁🍓🍩
                        </div>
                    </div>

                    <h2 class="h3 fw-bold"
                        style="color: #93645C;">
                        Welcome to Our Sweet Corner!
                    </h2>

                    <p class="small mt-3"
                       style="color: #A98772;">
                        Temukan camilan favoritmu dan nikmati hari yang lebih manis bersama SnackMart!
                    </p>

                    <p class="small mt-4"
                       style="color: #B58C7B;">
                        A little sweetness makes every day better ♡
                    </p>

                </div>

            </div>


            <!-- BAGIAN KANAN: FORM LOGIN -->
            <div class="col-12 col-md-6 login-right">

                <div class="mb-4">

                    <span class="badge rounded-pill px-3 py-2 mb-3"
                          style="background-color: #FFF0C9; color: #A96668;">
                        🍓 HELLO, SWEET TO YOU!
                    </span>

                    <h2 class="fw-bold"
                        style="color: #76504B;">
                        Welcome Back!
                    </h2>

                    <p class="small text-soft mt-2">
                        Silakan masuk ke akun SnackMart kamu.
                    </p>

                </div>


                <!-- STATUS LOGIN -->
                @if (session('status'))
                    <div class="alert alert-success small mb-3" role="alert">
                        {{ session('status') }}
                    </div>
                @endif


                <!-- FORM LOGIN -->
                <form id="formLogin"
                      method="POST"
                      action="{{ route('login') }}"
                      class="w-100 mx-auto"
                      style="max-width: 420px;">

                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-4">

                        <label for="email" class="login-label">
                            Email Address
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            inputmode="email"
                            enterkeyhint="next"
                            placeholder="Masukkan email kamu"
                            class="form-control login-input"
                        >

                        @error('email')
                            <p class="small text-danger mt-2 mb-0">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <!-- PASSWORD -->
                    <div class="mb-4">

                        <label for="password" class="login-label">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            enterkeyhint="go"
                            placeholder="Masukkan password"
                            class="form-control login-input"
                        >

                        @error('password')
                            <p class="small text-danger mt-2 mb-0">
                                {{ $message }}
                            </p>
                        @enderror

                    </div>


                    <!-- REMEMBER ME -->
                    <div class="form-check mb-4">

                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="form-check-input"
                            style="accent-color: #C77F83;"
                        >

                        <label for="remember_me"
                               class="form-check-label small"
                               style="color: #987A70;">
                            Remember me
                        </label>

                    </div>


                    <!-- FORGOT PASSWORD -->
                    <div class="mb-4">

                        @if (Route::has('password.request'))

                            <a href="{{ route('password.request') }}"
                               class="small"
                               style="color: #BD7C80; text-decoration: none;">
                                Forgot password?
                            </a>

                        @endif

                    </div>


                    <!-- TOMBOL LOGIN -->
                    <button
                        type="submit"
                        id="tombolLogin"
                        class="login-button">

                        LOGIN NOW ♡

                    </button>

                </form>


                <!-- LINK REGISTER -->
                <div class="text-center mt-4">

                    <p class="small"
                       style="color: #987A70;">

                        Belum punya akun?

                        <a href="{{ route('register') }}"
                           class="login-link">
                            Daftar sekarang
                        </a>

                    </p>

                    <p class="small mt-4"
                       style="color: #B99A91;">
                        ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- FUNGSI NEXT DAN LOGIN PADA KEYBOARD -->
    <script>

        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const formLogin = document.getElementById('formLogin');

        // Enter pada email berpindah ke password
        emailInput.addEventListener('keydown', function(event) {

            if (event.key === 'Enter') {
                event.preventDefault();
                passwordInput.focus();
            }

        });

        // Enter pada password mengirim formulir login
        passwordInput.addEventListener('keydown', function(event) {

            if (event.key === 'Enter') {
                event.preventDefault();
                formLogin.requestSubmit();
            }

        });

    </script>

</body>
</html>