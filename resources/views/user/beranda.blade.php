<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - SnackMart</title>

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
            font-weight: 600;
            text-decoration: none;
        }

        .snack-link:hover,
        .snack-link.active {
            color: #C77F83;
        }

        .snack-shadow {
            box-shadow: 0 8px 25px rgba(174, 119, 105, 0.10);
        }

        .snack-container {
            max-width: 1200px;
        }

        .snack-button {
            background-color: #D99599;
            color: #4B302D;
            border: none;
            font-weight: 800;
        }

        .snack-button:hover {
            background-color: #C77F83;
            color: #4B302D;
        }

        .snack-button-soft {
            background-color: #FFE5E5;
            color: #A96668;
            border: none;
            font-weight: 700;
        }

        .snack-button-soft:hover {
            background-color: #F5D0D0;
            color: #A96668;
        }

        .hero-banner {
            background-color: #FFF0C9;
            border-radius: 30px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .hero-decoration {
            position: absolute;
            right: 25px;
            top: 15px;
            font-size: 90px;
            opacity: 0.20;
            pointer-events: none;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 650px;
        }

        .section-title {
            color: #93645C;
            font-weight: 800;
        }

        .section-description {
            color: #A98772;
        }

        .category-card {
            width: 112px;
            min-width: 112px;
            border: 1px solid #F5E6DF;
            border-radius: 18px;
            transition: 0.2s ease;
        }

        .category-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(174, 119, 105, 0.15);
        }

        .product-card {
            border: 1px solid #F5E6DF;
            border-radius: 24px;
            overflow: hidden;
            transition: 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(174, 119, 105, 0.13);
        }

        .product-image {
            height: 190px;
            background-color: #FFF0C9;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-category {
            background-color: #FFF0C9;
            color: #A96668;
        }

        .product-price {
            color: #C77F83;
            font-weight: 800;
        }

        .stock-available {
            background-color: #E7F4E5;
            color: #548653;
        }

        .stock-empty {
            background-color: #FFE5E5;
            color: #C16D73;
        }

        .quantity-input {
            max-width: 65px;
            text-align: center;
            border-color: #F3D8D8;
            color: #76504B;
            font-weight: 700;
        }

        .quantity-button {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            font-size: 20px;
            font-weight: 800;
        }

        .quantity-minus {
            background-color: #FFE5E5;
            color: #A96668;
            border: none;
        }

        .quantity-plus {
            background-color: #FFF0C9;
            color: #A96668;
            border: none;
        }

        .snack-footer {
            color: #B99A91;
            border-top: 1px solid #F0D8D3;
        }

        .modal-snack {
            border: none;
            border-radius: 25px;
            box-shadow: 0 8px 25px rgba(174, 119, 105, 0.15);
        }

        .modal-snack .modal-content {
            border: none;
            border-radius: 25px;
        }

        .modal-snack .modal-body {
            padding: 35px;
        }

        @media (max-width: 576px) {
            .hero-banner {
                padding: 25px;
            }

            .hero-decoration {
                font-size: 55px;
                right: 10px;
            }

            .modal-snack .modal-body {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar snack-navbar py-3">
        <div class="container snack-container d-flex flex-wrap justify-content-between align-items-center gap-3">

            <!-- LOGO -->
            <a href="{{ route('user.beranda') }}"
               class="snack-brand d-flex align-items-center gap-3">

                <span class="fs-1">🍪</span>

                <div>
                    <h1 class="h3 fw-bold mb-0">SnackMart</h1>
                    <p class="small mb-0" style="color:#A98772;">
                        Sweet Bites, Happy Days
                    </p>
                </div>
            </a>

            <!-- MENU NAVBAR -->
            <div class="d-flex flex-wrap align-items-center gap-3">

                <a href="{{ route('user.beranda') }}"
                   class="snack-link active">
                    Beranda
                </a>

                <a href="{{ route('keranjang.index') }}"
                   class="snack-link">
                    🛒 Keranjang

                    <span class="badge rounded-pill"
                          style="background-color:#FFE5E5; color:#A96668;">
                        {{ collect(session('keranjang', []))->sum('jumlah') }}
                    </span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="snack-link">
                    👤 Profil Saya
                </a>

                <span class="badge rounded-pill px-3 py-2"
                      style="background-color:#FFF0C9; color:#A96668; font-size:13px;">
                    Hai, {{ Auth::user()->name }}! 🍓
                </span>

                <button type="button"
                        class="btn snack-button-soft rounded-pill px-3 py-2"
                        data-bs-toggle="modal"
                        data-bs-target="#modalLogout">
                    Logout ↗️
                </button>

            </div>
        </div>
    </nav>


    <!-- MODAL KONFIRMASI LOGOUT -->
    <div class="modal fade" id="modalLogout" tabindex="-1"
         aria-labelledby="judulModalLogout" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-snack">

                <div class="modal-body text-center">

                    <div class="display-3 mb-3">🍓</div>

                    <h2 class="h3 fw-bold"
                        id="judulModalLogout"
                        style="color:#93645C;">
                        Yakin ingin keluar?
                    </h2>

                    <p class="small mt-4" style="color:#A98772;">
                        Apakah kamu yakin ingin mengakhiri sesi belanja
                        sebagai Pembeli SnackMart?
                    </p>

                    <p class="small" style="color:#A98772;">
                        Semoga kamu menikmati pengalaman belanjamu hari ini! ♡
                    </p>

                    <div class="d-flex gap-3 mt-4">

                        <button type="button"
                                class="btn flex-fill py-3 fw-bold"
                                style="background-color:#FFF0C9; color:#93645C; border-radius:12px;"
                                data-bs-dismiss="modal">
                            Batal
                        </button>

                        <form action="{{ route('logout') }}" method="POST"
                              class="flex-fill">
                            @csrf

                            <button type="submit"
                                    class="btn w-100 py-3 fw-bold text-white"
                                    style="background-color:#D99599; border-radius:12px;">
                                Ya, Logout
                            </button>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>


    <!-- KONTEN UTAMA -->
    <main class="container snack-container py-4 py-md-5">

        <!-- NOTIFIKASI -->
        @if (session('success'))
            <div class="alert alert-success rounded-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert rounded-4 mb-4"
                 style="background-color:#FFE5E5; color:#B6535B;">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert rounded-4 mb-4"
                 style="background-color:#FFE5E5; color:#B6535B;">

                @foreach ($errors->all() as $error)
                    <p class="mb-1">{{ $error }}</p>
                @endforeach

            </div>
        @endif


        <!-- HERO BANNER -->
        <section class="hero-banner snack-shadow mb-5">

            <div class="hero-decoration">
                🍩
            </div>

            <div class="hero-content">

                <span class="badge bg-white rounded-pill px-3 py-2 mb-3"
                      style="color:#A96668;">
                    🍓 WELCOME TO SNACKMART
                </span>

                <h2 class="display-6 fw-bold"
                    style="color:#93645C;">
                    Temukan Camilan Favoritmu!
                </h2>

                <p class="mt-3 mb-0"
                   style="color:#A98772; line-height:1.8;">
                    Hai, {{ Auth::user()->name }}! Saatnya menikmati berbagai pilihan
                    camilan lezat untuk menemani hari-harimu.
                </p>

                <a href="#produk"
                   class="btn snack-button mt-4 px-5 py-3 rounded-3 shadow-sm">
                    Lihat Produk ♡
                </a>

            </div>
        </section>


        <!-- KATEGORI CAMILAN -->
        <section class="mb-5">

            <div class="mb-4">
                <h2 class="h4 section-title">
                    Temukan Camilanmu
                </h2>

                <p class="small section-description mb-0">
                    Pilih kategori camilan favoritmu ♡
                </p>
            </div>

            <div class="d-flex flex-wrap gap-3">

                <div class="category-card bg-white p-3 text-center snack-shadow">
                    <div class="fs-2 mb-2">🍟</div>
                    <p class="fw-bold small mb-0">Keripik</p>
                </div>

                <div class="category-card bg-white p-3 text-center snack-shadow">
                    <div class="fs-2 mb-2">🍪</div>
                    <p class="fw-bold small mb-0">Cookies</p>
                </div>

                <div class="category-card bg-white p-3 text-center snack-shadow">
                    <div class="fs-2 mb-2">🍫</div>
                    <p class="fw-bold small mb-0">Cokelat</p>
                </div>

                <div class="category-card bg-white p-3 text-center snack-shadow">
                    <div class="fs-2 mb-2">🍬</div>
                    <p class="fw-bold small mb-0">Permen</p>
                </div>

                <div class="category-card bg-white p-3 text-center snack-shadow">
                    <div class="fs-2 mb-2">🧁</div>
                    <p class="fw-bold small mb-0">Lainnya</p>
                </div>

            </div>
        </section>


        <!-- DAFTAR PRODUK -->
        <section id="produk" class="mt-5">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                <div>
                    <h2 class="h3 fw-bold section-title">
                        Pilihan Camilan
                    </h2>

                    <p class="small section-description mb-0">
                        Camilan lezat yang tersedia di SnackMart ♡
                    </p>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background-color:#FFE5E5; color:#A96668;">
                    {{ $products->count() }} Produk
                </span>

            </div>


            <!-- GRID PRODUK BOOTSTRAP -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">

                @forelse ($products as $product)

                    <div class="col">

                        <div class="card product-card h-100 bg-white snack-shadow">

                            <!-- GAMBAR PRODUK -->
                            <div class="product-image">

                                @if ($product->gambar)
                                    <img
                                        src="{{ asset('storage/' . $product->gambar) }}"
                                        alt="{{ $product->nama_produk }}"
                                    >
                                @else
                                    <span class="display-3">🍪</span>
                                @endif

                            </div>


                            <!-- INFORMASI PRODUK -->
                            <div class="card-body p-4">

                                <span class="badge product-category rounded-pill px-3 py-2">
                                    {{ $product->kategori }}
                                </span>

                                <h3 class="h5 fw-bold mt-3"
                                    style="color:#76504B;">
                                    {{ $product->nama_produk }}
                                </h3>

                                <p class="small mt-2 mb-0"
                                   style="color:#A98772; min-height:40px;">
                                    {{ $product->deskripsi }}
                                </p>


                                <!-- HARGA DAN STOK -->
                                <div class="d-flex justify-content-between align-items-center mt-4">

                                    <div>
                                        <p class="small mb-1"
                                           style="color:#B99A91;">
                                            Harga
                                        </p>

                                        <p class="mb-0 product-price">
                                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    @if ($product->stok > 0)

                                        <span class="badge stock-available rounded-pill px-3 py-2">
                                            Stok: {{ $product->stok }}
                                        </span>

                                    @else

                                        <span class="badge stock-empty rounded-pill px-3 py-2">
                                            Habis
                                        </span>

                                    @endif

                                </div>


                                <!-- PILIH JUMLAH DAN KERANJANG -->
                                <div class="mt-4">

                                    @if ($product->stok > 0)

                                        <form action="{{ route('keranjang.tambah', $product->id) }}"
                                              method="POST">

                                            @csrf

                                            <label class="form-label small fw-bold"
                                                   style="color:#93645C;">
                                                Jumlah pembelian
                                            </label>

                                            <div class="d-flex align-items-center gap-2 mb-3">

                                                <button type="button"
                                                        onclick="kurangiJumlah(this)"
                                                        class="quantity-button quantity-minus">
                                                    −
                                                </button>

                                                <input type="number"
                                                       name="jumlah"
                                                       value="1"
                                                       min="1"
                                                       max="{{ $product->stok }}"
                                                       class="form-control quantity-input">

                                                <button type="button"
                                                        onclick="tambahJumlah(this)"
                                                        class="quantity-button quantity-plus">
                                                    +
                                                </button>

                                                <span class="small"
                                                      style="color:#A98772;">
                                                    Maks. {{ $product->stok }}
                                                </span>

                                            </div>

                                            <button type="submit"
                                                    class="btn snack-button w-100 py-3 rounded-3">
                                                🛒 Tambah ke Keranjang
                                            </button>

                                        </form>

                                    @else

                                        <button type="button"
                                                disabled
                                                class="btn btn-secondary w-100 py-3 rounded-3">
                                            Stok Habis
                                        </button>

                                    @endif

                                </div>

                            </div>
                        </div>
                    </div>

                @empty

                    <div class="col-12">

                        <div class="card border-0 rounded-4 p-5 text-center snack-shadow">

                            <div class="display-3 mb-3">🍩</div>

                            <h3 class="h4 fw-bold section-title">
                                Belum Ada Produk
                            </h3>

                            <p class="small section-description mb-0">
                                Nantikan camilan favoritmu di SnackMart!
                            </p>

                        </div>
                    </div>

                @endforelse

            </div>
        </section>


        <!-- FOOTER -->
        <footer class="snack-footer text-center py-4 mt-5">
            <p class="small mb-0">
                ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
            </p>
        </footer>

    </main>


    <!-- FUNGSI TOMBOL JUMLAH -->
    <script>
        function tambahJumlah(button) {
            let input = button.parentElement.querySelector('input[name="jumlah"]');

            let jumlah = parseInt(input.value) || 1;
            let maksimal = parseInt(input.max);

            if (jumlah < maksimal) {
                input.value = jumlah + 1;
            }
        }

        function kurangiJumlah(button) {
            let input = button.parentElement.querySelector('input[name="jumlah"]');

            let jumlah = parseInt(input.value) || 1;

            if (jumlah > 1) {
                input.value = jumlah - 1;
            }
        }
    </script>

</body>
</html>