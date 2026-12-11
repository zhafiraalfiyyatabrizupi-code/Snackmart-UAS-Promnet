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

        .page-header {
            background-color: white;
            box-shadow: 0 2px 8px rgba(174, 119, 105, 0.08);
        }

        .page-content {
            min-height: 100vh;
        }
    </style>
</head>

<body>

    <div class="page-content">

        <!-- NAVIGASI -->
        @include('layouts.navigation')

        <!-- JUDUL HALAMAN -->
        @isset($header)
            <header class="page-header py-4">
                <div class="container">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- KONTEN HALAMAN -->
        <main>
            {{ $slot }}
        </main>

    </div>

</body>
</html>