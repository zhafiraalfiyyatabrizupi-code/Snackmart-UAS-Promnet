<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Transaksi - SnackMart</title>

    <!-- Bootstrap 5 -->
    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .admin-container {
            max-width: 1450px;
        }

        .snack-link {
            color: #B87578;
            text-decoration: none;
            font-weight: 600;
        }

        .snack-link:hover {
            color: #A15E63;
            text-decoration: underline;
        }

        .total-card {
            background-color: #FFF0CE;
            color: #98766E;
            border-radius: 14px;
            padding: 14px 22px;
        }

        .transaction-card {
            background-color: white;
            border: 1px solid #F3E3DC;
            border-radius: 20px;
            overflow: hidden;
        }

        .transaction-header {
            padding: 24px;
            border-bottom: 1px solid #F3E3DC;
        }

        .transaction-table {
            min-width: 950px;
            vertical-align: middle;
        }

        .transaction-table thead th {
            background-color: #FCE8E8;
            color: #805B55;
            padding: 16px;
            font-size: 13px;
            white-space: nowrap;
        }

        .transaction-table tbody td {
            padding: 16px;
            border-bottom: 1px solid #F3E3DC;
            font-size: 14px;
        }

        .transaction-table tbody tr:hover {
            background-color: #FFFCF8;
        }

        .text-soft {
            color: #A98A83;
        }

        .transaction-footer {
            color: #B99A91;
        }
    </style>
</head>

<body>

    <div class="container-fluid admin-container p-3 p-md-4 p-lg-5">

        <!-- HEADER -->
        <a href="{{ route('admin.dashboard') }}" class="snack-link">
            ← Kembali ke Dashboard
        </a>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 mb-4">

            <div>
                <h1 class="h2 fw-bold">
                    Data Transaksi 🧾
                </h1>

                <p class="small text-soft mb-0">
                    Riwayat pembelian pelanggan SnackMart.
                </p>
            </div>

            <div class="total-card">

                <p class="small mb-1">
                    Total Transaksi
                </p>

                <p class="h3 fw-bold mb-0">
                    {{ $penjualans->count() }}
                </p>

            </div>

        </div>


        <!-- TABEL TRANSAKSI -->
        <section class="card transaction-card shadow-sm">

            <div class="transaction-header">

                <h2 class="h5 fw-bold mb-1">
                    Riwayat Penjualan
                </h2>

                <p class="small text-soft mb-0">
                    Daftar transaksi pembelian pelanggan.
                </p>

            </div>


            <div class="table-responsive">

                <table class="table transaction-table mb-0">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Transaksi</th>
                            <th>Nama Pembeli</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Total Harga</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($penjualans as $penjualan)

                            <tr>

                                <td>
                                    {{ $loop->iteration }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $penjualan->kode_transaksi }}
                                </td>

                                <td>
                                    {{ $penjualan->nama_pembeli }}
                                </td>

                                <td>
                                    {{ $penjualan->nama_produk }}
                                </td>

                                <td>
                                    {{ $penjualan->jumlah }}
                                </td>

                                <td class="fw-semibold text-nowrap">
                                    Rp{{ number_format($penjualan->total_harga, 0, ',', '.') }}
                                </td>

                                <td class="text-nowrap">
                                    {{ $penjualan->tanggal_penjualan }}
                                </td>

                                <td>
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background-color: #FFF0CE; color: #98766E;">
                                        {{ $penjualan->status }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5">

                                    <div class="fs-1 mb-3">
                                        🧾
                                    </div>

                                    <p class="fw-semibold mb-1">
                                        Belum Ada Transaksi
                                    </p>

                                    <p class="small text-soft mb-0">
                                        Riwayat transaksi penjualan belum tersedia.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>


        <!-- FOOTER -->
        <footer class="text-center transaction-footer small mt-4">
            ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
        </footer>

    </div>

</body>
</html>