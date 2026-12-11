<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - SnackMart</title>
    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .page-title {
            color: #684D4A;
            font-weight: 800;
        }

        .text-muted-custom {
            color: #A98A83;
        }

        .summary-card {
            background-color: #FFFFFF;
            border: 1px solid #F3E3DC;
            border-radius: 18px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 2px 8px rgba(104, 77, 74, 0.05);
        }

        .summary-value {
            color: #C77F83;
            font-size: 26px;
            font-weight: 800;
            margin-top: 12px;
        }

        .report-card {
            background-color: #FFFFFF;
            border: 1px solid #F3E3DC;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(104, 77, 74, 0.05);
        }

        .report-header {
            background-color: #FFFFFF;
            border-bottom: 1px solid #F3E3DC;
            padding: 24px;
        }

        .table thead th {
            background-color: #FCE8E8;
            color: #805B55;
            white-space: nowrap;
            padding: 16px;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            border-color: #F3E3DC;
        }

        .back-link {
            color: #B87578;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
            color: #A45F64;
        }

        footer {
            color: #B99A91;
        }
    </style>
</head>

<body>

<div class="container-fluid px-4 px-md-5 py-4 py-md-5">
    <div class="container-fluid" style="max-width: 1400px;">

        <a href="{{ route('admin.dashboard') }}" class="back-link">
            ← Kembali ke Dashboard
        </a>

        <div class="mt-4 mb-4">
            <h1 class="page-title">Laporan Penjualan 📊</h1>
            <p class="text-muted-custom mt-2">
                Ringkasan hasil transaksi dan aktivitas penjualan SnackMart.
            </p>
        </div>

        <!-- RINGKASAN PENJUALAN -->
        <div class="row g-4 mb-4">

            <div class="col-12 col-md-4">
                <div class="summary-card">
                    <p class="text-muted-custom mb-0">Total Pendapatan</p>
                    <h2 class="summary-value">
                        Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h2>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="summary-card">
                    <p class="text-muted-custom mb-0">Total Transaksi</p>
                    <h2 class="summary-value">
                        {{ $totalTransaksi }}
                    </h2>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="summary-card">
                    <p class="text-muted-custom mb-0">Produk Terjual</p>
                    <h2 class="summary-value">
                        {{ $totalProdukTerjual }}
                    </h2>
                </div>
            </div>

        </div>

        <!-- DETAIL LAPORAN -->
        <div class="report-card">

            <div class="report-header">
                <h2 class="fw-bold fs-5 mb-1">Detail Penjualan</h2>
                <p class="text-muted-custom mb-0">
                    Daftar seluruh transaksi pembelian pelanggan.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">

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
                                <td>{{ $loop->iteration }}</td>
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
                                <td class="fw-semibold">
                                    Rp{{ number_format($penjualan->total_harga, 0, ',', '.') }}
                                </td>
                                <td>
                                    {{ $penjualan->tanggal_penjualan }}
                                </td>
                                <td>
                                    {{ $penjualan->status }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted-custom">
                                    📊 Belum ada laporan penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

        <footer class="text-center small mt-4">
            ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
        </footer>

    </div>
</div>

</body>
</html>