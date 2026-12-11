<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SnackMart Admin</title>

   @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #FFFFFF;
            border-right: 1px solid #F3E3DC;
        }

        .admin-brand {
            color: #B87578;
        }

        .admin-menu-title {
            color: #B99A91;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .admin-link {
            display: block;
            color: #98766E;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.2s ease;
            margin-bottom: 7px;
        }

        .admin-link:hover {
            background-color: #FFF4E3;
            color: #B87578;
        }

        .admin-link.active {
            background-color: #FCE8E8;
            color: #B87578;
            font-weight: 800;
        }

        .sidebar-decoration {
            background-color: #FFF0CE;
            border-radius: 18px;
            padding: 18px;
        }

        .admin-main {
            min-width: 0;
        }

        .admin-text-muted {
            color: #A98A83;
        }

        .admin-banner {
            background-color: #FCE8E8;
            border-radius: 24px;
            padding: 35px;
            position: relative;
            overflow: hidden;
        }

        .admin-banner-decoration {
            position: absolute;
            right: 25px;
            bottom: 0;
            font-size: 100px;
            opacity: 0.7;
            pointer-events: none;
        }

        .admin-card {
            border: 1px solid #F3E3DC;
            border-radius: 18px;
            box-shadow: 0 3px 10px rgba(174, 119, 105, 0.05);
            transition: 0.2s ease;
        }

        .admin-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(174, 119, 105, 0.12);
        }

        .admin-icon {
            width: 48px;
            height: 48px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .admin-menu-card {
            display: block;
            color: #684D4A;
            text-decoration: none;
            height: 100%;
        }

        .admin-menu-card:hover {
            color: #684D4A;
        }

        .admin-button {
            background-color: #FCE8E8;
            color: #B87578;
            border: none;
            font-weight: 700;
        }

        .admin-button:hover {
            background-color: #F8DCDC;
            color: #B87578;
        }

        .admin-footer {
            color: #B99A91;
        }

        @media (max-width: 767px) {
            .admin-sidebar {
                width: 100%;
                min-height: auto;
                border-right: none;
                border-bottom: 1px solid #F3E3DC;
            }

            .sidebar-decoration {
                margin-top: 15px;
            }

            .admin-banner {
                padding: 25px;
            }

            .admin-banner-decoration {
                font-size: 60px;
                right: 10px;
            }
        }
    </style>
</head>

<body>

<div class="d-flex flex-column flex-md-row min-vh-100">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar p-4 d-flex flex-column">

        <!-- LOGO -->
        <div class="mb-4 mb-md-5">
            <h1 class="h2 fw-bold admin-brand mb-1">
                🍪 SnackMart
            </h1>

            <p class="small admin-text-muted mb-0">
                Sweet Bites, Happy Days
            </p>
        </div>

        <p class="admin-menu-title mb-3">
            MENU UTAMA
        </p>

        <!-- MENU NAVIGASI -->
        <nav>

            <a href="{{ route('admin.dashboard') }}"
               class="admin-link active">
                🏠 &nbsp; Dashboard
            </a>

            <a href="{{ route('admin.produk.index') }}"
               class="admin-link">
                📦 &nbsp; Data Produk
            </a>

            <a href="{{ route('admin.produk.create') }}"
               class="admin-link">
                ➕ &nbsp; Tambah Produk
            </a>

            <a href="{{ route('admin.penjualan.index') }}"
               class="admin-link">
                🧾 &nbsp; Data Transaksi
            </a>

            <a href="{{ route('admin.penjualan.laporan') }}"
               class="admin-link">
                📊 &nbsp; Laporan Penjualan
            </a>

        </nav>

        <!-- DEKORASI SIDEBAR -->
        <div class="mt-md-auto pt-4">

            <div class="sidebar-decoration">

                <div class="fs-2 mb-2">
                    🧁 🍓
                </div>

                <p class="fw-bold small mb-1">
                    Sweet Business!
                </p>

                <p class="small admin-text-muted mb-0">
                    Manage your delicious shop with SnackMart.
                </p>

            </div>

            <p class="small text-center admin-footer mt-4 mb-0">
                ©️ 2026 SnackMart
            </p>

        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="admin-main flex-grow-1 p-3 p-md-4 p-lg-5">

        <!-- TOPBAR -->
        <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 mb-md-5">

            <div>
                <p class="small admin-text-muted mb-1">
                    Welcome back, Admin! 👋
                </p>

                <h2 class="h3 fw-bold mb-0">
                    Dashboard Overview
                </h2>
            </div>

            <!-- ADMIN PROFILE -->
            <div class="d-flex flex-wrap align-items-center gap-3">

                <div class="d-flex align-items-center gap-3 bg-white border rounded-4 p-3"
                     style="border-color:#F3E3DC !important;">

                    <div class="admin-icon"
                         style="background-color:#FCE8E8;">
                        👩🏻‍💻
                    </div>

                    <div>
                        <p class="small fw-bold mb-1">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="small admin-text-muted mb-0">
                            Administrator
                        </p>
                    </div>

                </div>

                <!-- LOGOUT -->
                <form action="{{ route('logout') }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin akan keluar sebagai Admin?')">

                    @csrf

                    <button type="submit"
                            class="btn admin-button px-4 py-3 rounded-3">
                        Logout
                    </button>

                </form>

            </div>

        </header>


        <!-- WELCOME BANNER -->
        <section class="admin-banner mb-4 mb-md-5">

            <div class="position-relative" style="z-index:2; max-width:600px;">

                <span class="badge bg-white rounded-pill px-3 py-2 mb-3"
                      style="color:#B87578;">
                    🍓 SWEET CORNER · SWEET BITES, HAPPY DAYS!
                </span>

                <h3 class="h2 fw-bold mb-3">
                    Make Your Snack Business Sweeter 🍰
                </h3>

                <p class="small mb-0"
                   style="color:#98766E; line-height:1.8;">
                    Kelola produk, pantau persediaan, dan siapkan pengalaman
                    belanja terbaik untuk pelanggan SnackMart.
                </p>

                <p class="small fw-semibold mt-4 mb-0"
                   style="color:#B87578;">
                    A little sweetness makes every day better! ♡
                </p>

            </div>

            <div class="admin-banner-decoration">
                🍩
            </div>

        </section>


        <!-- STATISTICS -->
        <section class="mb-4 mb-md-5">

            <div class="mb-4">

                <h3 class="h4 fw-bold mb-1">
                    Ringkasan Toko
                </h3>

                <p class="small admin-text-muted mb-0">
                    Informasi persediaan produk SnackMart
                </p>

            </div>

            <!-- GRID STATISTIK BOOTSTRAP -->
            <div class="row g-4">

                <!-- TOTAL PRODUK -->
                <div class="col-12 col-sm-6 col-xl-4">

                    <div class="card admin-card h-100 bg-white">
                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <p class="small admin-text-muted fw-medium mb-0">
                                    Total Produk
                                </p>

                                <div class="admin-icon"
                                     style="background-color:#FFF0CE;">
                                    📦
                                </div>

                            </div>

                            <h4 class="display-6 fw-bold mt-4 mb-2">
                                {{ $totalProduk }}
                            </h4>

                            <p class="small admin-text-muted mb-0">
                                Seluruh produk dalam katalog
                            </p>

                        </div>
                    </div>

                </div>


                <!-- PRODUK TERSEDIA -->
                <div class="col-12 col-sm-6 col-xl-4">

                    <div class="card admin-card h-100"
                         style="background-color:#FFF0CE;">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <p class="small fw-medium mb-0"
                                   style="color:#98766E;">
                                    Produk Tersedia
                                </p>

                                <div class="admin-icon bg-white">
                                    ✅
                                </div>

                            </div>

                            <h4 class="display-6 fw-bold mt-4 mb-2">
                                {{ $produkTersedia }}
                            </h4>

                            <p class="small mb-0"
                               style="color:#98766E;">
                                Produk dengan stok tersedia
                            </p>

                        </div>
                    </div>

                </div>


                <!-- PRODUK HABIS -->
                <div class="col-12 col-sm-6 col-xl-4">

                    <div class="card admin-card h-100"
                         style="background-color:#FCE8E8;">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center">

                                <p class="small fw-medium mb-0"
                                   style="color:#98766E;">
                                    Produk Habis
                                </p>

                                <div class="admin-icon bg-white">
                                    ⚠️
                                </div>

                            </div>

                            <h4 class="display-6 fw-bold mt-4 mb-2">
                                {{ $produkHabis }}
                            </h4>

                            <p class="small mb-0"
                               style="color:#98766E;">
                                Produk yang perlu diisi ulang
                            </p>

                        </div>
                    </div>

                </div>

            </div>

        </section>


        <!-- MANAGEMENT MENU -->
        <section>

            <div class="mb-4">

                <h3 class="h4 fw-bold mb-1">
                    Kelola Toko Kamu
                </h3>

                <p class="small admin-text-muted mb-0">
                    Pilih menu untuk mengelola aktivitas SnackMart.
                </p>

            </div>

            <!-- GRID MENU BOOTSTRAP -->
            <div class="row g-4">

                <!-- DATA PRODUK -->
                <div class="col-12 col-md-6">

                    <a href="{{ route('admin.produk.index') }}"
                       class="admin-menu-card">

                        <div class="card admin-card bg-white h-100">
                            <div class="card-body p-4">

                                <div class="admin-icon mb-4"
                                     style="background-color:#FFF0CE; width:56px; height:56px; font-size:28px;">
                                    🛍️
                                </div>

                                <h4 class="h5 fw-bold">
                                    Data Produk
                                </h4>

                                <p class="small admin-text-muted mt-2">
                                    Lihat, cari, edit, dan hapus produk yang dijual.
                                </p>

                                <p class="small fw-bold mt-4 mb-0"
                                   style="color:#C77F83;">
                                    Buka Menu →
                                </p>

                            </div>
                        </div>

                    </a>

                </div>


                <!-- TAMBAH PRODUK -->
                <div class="col-12 col-md-6">

                    <a href="{{ route('admin.produk.create') }}"
                       class="admin-menu-card">

                        <div class="card admin-card h-100"
                             style="background-color:#FFF0CE;">

                            <div class="card-body p-4">

                                <div class="admin-icon bg-white mb-4"
                                     style="width:56px; height:56px; font-size:28px;">
                                    🍪
                                </div>

                                <h4 class="h5 fw-bold">
                                    Tambah Produk
                                </h4>

                                <p class="small mt-2"
                                   style="color:#98766E;">
                                    Tambahkan camilan baru ke dalam katalog SnackMart.
                                </p>

                                <p class="small fw-bold mt-4 mb-0"
                                   style="color:#C77F83;">
                                    Tambah Sekarang →
                                </p>

                            </div>
                        </div>

                    </a>

                </div>


                <!-- DATA TRANSAKSI -->
                <div class="col-12 col-md-6">

                    <a href="{{ route('admin.penjualan.index') }}"
                       class="admin-menu-card">

                        <div class="card admin-card h-100"
                             style="background-color:#FCE8E8;">

                            <div class="card-body p-4">

                                <div class="admin-icon bg-white mb-4"
                                     style="width:56px; height:56px; font-size:28px;">
                                    🧾
                                </div>

                                <h4 class="h5 fw-bold">
                                    Data Transaksi
                                </h4>

                                <p class="small mt-2"
                                   style="color:#98766E;">
                                    Melihat dan mengelola transaksi pembelian pelanggan.
                                </p>

                                <p class="small fw-bold mt-4 mb-0"
                                   style="color:#C77F83;">
                                    Buka Menu →
                                </p>

                            </div>
                        </div>

                    </a>

                </div>


                <!-- LAPORAN PENJUALAN -->
                <div class="col-12 col-md-6">

                    <a href="{{ route('admin.penjualan.laporan') }}"
                       class="admin-menu-card">

                        <div class="card admin-card bg-white h-100">

                            <div class="card-body p-4">

                                <div class="admin-icon mb-4"
                                     style="background-color:#FFF0CE; width:56px; height:56px; font-size:28px;">
                                    📊
                                </div>

                                <h4 class="h5 fw-bold">
                                    Laporan Penjualan
                                </h4>

                                <p class="small admin-text-muted mt-2">
                                    Ringkasan hasil transaksi dan aktivitas penjualan.
                                </p>

                                <p class="small fw-bold mt-4 mb-0"
                                   style="color:#C77F83;">
                                    Lihat Laporan →
                                </p>

                            </div>
                        </div>

                    </a>

                </div>

            </div>

        </section>


        <!-- FOOTER -->
        <footer class="text-center admin-footer mt-5 pb-3">
            <p class="small mb-0">
                ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
            </p>
        </footer>

    </main>

</div>

</body>
</html>