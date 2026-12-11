<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SnackMart') }}</title>

    <!-- Bootstrap 5 -->
    @vite('resources/js/app.js')

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #FFF9F0;
            color: #805B55;
        }

        .guest-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        .guest-logo {
            color: #B87578;
            font-size: 32px;
            font-weight: bold;
            text-decoration: none;
            margin-bottom: 20px;
        }

        .guest-card {
            width: 100%;
            max-width: 450px;
            background-color: white;
            border: 1px solid #F2D9D5;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(174, 119, 105, 0.08);
        }

        @media (max-width: 576px) {
            .guest-card {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="guest-wrapper">

        <!-- LOGO SNACKMART -->
        <a href="/" class="guest-logo">
            🍪 SnackMart
        </a>

        <!-- KONTEN LOGIN / REGISTER -->
        <div class="guest-card">

            {{ $slot }}

        </div>

    </div>

</body>
</html>