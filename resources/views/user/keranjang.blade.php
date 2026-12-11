<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        body {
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

        .snack-link {
            color: #987A70;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .snack-link:hover,
        .snack-link.active {
            color: #C77F83;
        }

        .snack-container {
            max-width: 1050px;
        }

        .snack-shadow {
            box-shadow: 0 8px 25px rgba(174, 119, 105, 0.10);
        }

        .snack-card {
            background-color: white;
            border: 1px solid #F5E6DF;
            border-radius: 20px;
        }

        .snack-title {
            color: #93645C;
        }

        .snack-muted {
            color: #A98772;
        }

        .snack-button {
            background-color: #C77F83;
            color: white;
            border: none;
            font-weight: 800;
        }

        .snack-button:hover {
            background-color: #A96668;
            color: white;
        }

        .snack-badge {
            background-color: #FFE5E5;
            color: #A96668;
        }

        .product-image {
            width: 112px;
            height: 112px;
            flex-shrink: 0;
            background-color: #FFF0C9;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .quantity-button {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            border: none;
            font-size: 20px;
            font-weight: 800;
        }

        .quantity-minus {
            background-color: #FFE5E5;
            color: #A96668;
        }

        .quantity-minus:hover {
            background-color: #F8D1D1;
        }

        .quantity-plus {
            background-color: #FFF0C9;
            color: #A96668;
        }

        .quantity-plus:hover {
            background-color: #F7E3A9;
        }

        .delete-button {
            background-color: #FFE5E5;
            color: #B85F68;
            border: none;
            font-weight: 700;
        }

        .delete-button:hover {
            background-color: #F8D1D1;
            color: #B85F68;
        }

        .checkout-summary {
            background-color: #FFF0C9;
            border-radius: 24px;
        }

        .checkout-divider {
            border-color: #E8D5A8;
        }

        .snack-footer {
            border-top: 1px solid #F0D8D3;
            color: #B99A91;
        }

        @media (max-width: 576px) {
            .product-image {
                width: 90px;
                height: 90px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar snack-navbar py-3">
        <div class="container snack-container d-flex flex-wrap justify-content-between align-items-center gap-3">

            <!-- LOGO -->
            <a href="{{ route('user.beranda') }}" class="snack-brand">
                <h1 class="h3 fw-bold mb-0">
                    🍪 SnackMart
                </h1>

                <p class="small snack-muted mb-0">
                    Sweet Bites, Happy Days
                </p>
            </a>

            <!-- MENU -->
            <div class="d-flex flex-wrap align-items-center gap-3">

                <a href="{{ route('user.beranda') }}"
                   class="snack-link">
                    Beranda
                </a>

                <a href="{{ route('keranjang.index') }}"
                   class="snack-link active">
                    🛒 Keranjang
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="snack-link">
                    Profil Saya
                </a>

            </div>
        </div>
    </nav>


    <!-- KONTEN KERANJANG -->
    <main class="container snack-container py-5">

        <!-- JUDUL -->
        <div class="mb-4">

            <span class="badge snack-badge rounded-pill px-3 py-2">
                🛒 YOUR SHOPPING CART
            </span>

            <h2 class="display-6 fw-bold snack-title mt-3">
                Keranjang Belanja
            </h2>

            <p class="small snack-muted mt-2">
                Periksa kembali camilan pilihanmu sebelum checkout ♡
            </p>

        </div>


        <!-- PESAN NOTIFIKASI -->
        @if (session('success'))
            <div class="alert alert-success rounded-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger rounded-4 mb-4">
                {{ session('error') }}
            </div>
        @endif


        <!-- PERHITUNGAN TOTAL -->
        @php
            $total = 0;
            $totalItem = 0;
        @endphp

        @foreach ($keranjang as $item)
            @php
                $totalItem += $item['jumlah'];
                $total += $item['harga'] * $item['jumlah'];
            @endphp
        @endforeach


        @if (count($keranjang) > 0)

            <!-- INFORMASI KERANJANG -->
            <div class="card snack-card snack-shadow mb-4">
                <div class="card-body p-4">

                    <div class="row align-items-center g-3">

                        <div class="col-6">
                            <p class="small snack-muted mb-1">
                                Produk pilihanmu
                            </p>

                            <h3 class="h5 fw-bold snack-title mb-0">
                                {{ count($keranjang) }} Jenis Produk
                            </h3>
                        </div>

                        <div class="col-6 text-end">
                            <p class="small snack-muted mb-1">
                                Total item
                            </p>

                            <h3 class="h5 fw-bold mb-0"
                                style="color:#C77F83;">
                                {{ $totalItem }} Item
                            </h3>
                        </div>

                    </div>

                </div>
            </div>


            <!-- DAFTAR PRODUK -->
            <div class="d-flex flex-column gap-3">

                @foreach ($keranjang as $id => $item)

                    @php
                        $subtotal = $item['harga'] * $item['jumlah'];
                    @endphp

                    <div class="card snack-card snack-shadow">

                        <div class="card-body p-4">

                            <div class="row align-items-center g-4">

                                <!-- GAMBAR -->
                                <div class="col-12 col-sm-auto">

                                    <div class="product-image mx-auto mx-sm-0">

                                        @if (!empty($item['gambar']))

                                            <img
                                                src="{{ asset('storage/' . $item['gambar']) }}"
                                                alt="{{ $item['nama_produk'] }}"
                                            >

                                        @else

                                            <span class="display-5">🍪</span>

                                        @endif

                                    </div>

                                </div>


                                <!-- INFORMASI PRODUK -->
                                <div class="col">

                                    <div class="text-center text-sm-start">

                                        <span class="badge rounded-pill px-3 py-2"
                                              style="background-color:#FFF0C9; color:#A96668;">
                                            Produk SnackMart
                                        </span>

                                        <h3 class="h5 fw-bold mt-2 mb-1">
                                            {{ $item['nama_produk'] }}
                                        </h3>

                                        <p class="small snack-muted mb-0">
                                            Rp{{ number_format($item['harga'], 0, ',', '.') }} per item
                                        </p>


                                        <!-- PENGATUR JUMLAH -->
                                        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-start gap-3 mt-3">

                                            <span class="small fw-bold snack-title">
                                                Jumlah:
                                            </span>

                                            <!-- KURANGI -->
                                            <form action="{{ route('keranjang.kurangiJumlah', $id) }}"
                                                  method="POST">

                                                @csrf

                                                <button type="submit"
                                                        class="quantity-button quantity-minus"
                                                        title="Kurangi jumlah">
                                                    −
                                                </button>

                                            </form>

                                            <!-- JUMLAH -->
                                            <span class="fw-bold snack-title text-center"
                                                  style="min-width:30px;">
                                                {{ $item['jumlah'] }}
                                            </span>

                                            <!-- TAMBAH -->
                                            <form action="{{ route('keranjang.tambahJumlah', $id) }}"
                                                  method="POST">

                                                @csrf

                                                <button type="submit"
                                                        class="quantity-button quantity-plus"
                                                        title="Tambah jumlah">
                                                    +
                                                </button>

                                            </form>

                                        </div>


                                        <!-- SUBTOTAL -->
                                        <p class="fw-bold mt-3 mb-0"
                                           style="color:#C77F83;">
                                            Subtotal: Rp{{ number_format($subtotal, 0, ',', '.') }}
                                        </p>

                                    </div>

                                </div>


                                <!-- HAPUS PRODUK -->
                                <div class="col-12 col-sm-auto">

                                    <form
                                        action="{{ route('keranjang.hapus', $id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus seluruh produk ini dari keranjang?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn delete-button px-4 py-3 rounded-3 w-100">
                                            🗑 Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>


            <!-- RINGKASAN PEMBAYARAN -->
            <div class="checkout-summary snack-shadow p-4 p-md-5 mt-5">

                <h3 class="h4 fw-bold snack-title mb-4">
                    Ringkasan Belanja ♡
                </h3>

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <span class="small">
                        Jumlah jenis produk
                    </span>

                    <span class="small fw-bold">
                        {{ count($keranjang) }} Produk
                    </span>

                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <span class="small">
                        Total item
                    </span>

                    <span class="small fw-bold">
                        {{ $totalItem }} Item
                    </span>

                </div>


                <!-- TOTAL BELANJA -->
                <div class="border-top checkout-divider pt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">

                    <span class="fw-bold h5 mb-0">
                        Total Belanja
                    </span>

                    <span class="fw-bold fs-4"
                          style="color:#C77F83;">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </span>

                </div>


                <!-- CHECKOUT -->
                <form
                    action="{{ route('keranjang.checkout') }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menyelesaikan checkout?')">

                    @csrf

                    <button type="submit"
                            class="btn snack-button w-100 py-3 rounded-3 mt-4 shadow-sm">
                        Checkout Sekarang ♡
                    </button>

                </form>

                <p class="small text-center snack-muted mt-3 mb-0">
                    Terima kasih sudah berbelanja di SnackMart 🍓
                </p>

            </div>


        @else

            <!-- KERANJANG KOSONG -->
            <div class="card snack-card snack-shadow text-center p-4 p-md-5">

                <div class="display-1 mb-3">
                    🛒
                </div>

                <h3 class="h3 fw-bold snack-title">
                    Keranjangmu Masih Kosong
                </h3>

                <p class="small snack-muted mt-2">
                    Sepertinya kamu belum memilih camilan.
                    Yuk, temukan camilan favoritmu!
                </p>

                <a href="{{ route('user.beranda') }}"
                   class="btn snack-button px-4 py-3 rounded-3 mt-4 align-self-center">
                    🍪 Belanja Sekarang
                </a>

            </div>

        @endif


        <!-- KEMBALI BELANJA -->
        <div class="text-center mt-5">

            <a href="{{ route('user.beranda') }}"
               class="snack-link fw-bold">
                ← Kembali Belanja
            </a>

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="snack-footer text-center py-4 mt-4">

        <p class="small mb-0">
            ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
        </p>

    </footer>

</body>
</html>