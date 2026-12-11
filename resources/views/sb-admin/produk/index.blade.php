<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Produk - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .admin-container {
            max-width: 1450px;
        }

        .text-snack {
            color: #B87578;
        }

        .text-muted-snack {
            color: #A98A83;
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

        .snack-card {
            background-color: white;
            border: 1px solid #F3E3DC;
            border-radius: 24px;
            box-shadow: 0 4px 15px rgba(174, 119, 105, 0.06);
        }

        .snack-card-header {
            border-bottom: 1px solid #F3E3DC;
            padding: 25px;
        }

        .snack-card-footer {
            background-color: #FFF9F2;
            border-top: 1px solid #F3E3DC;
            padding: 16px 25px;
        }

        .snack-primary {
            background-color: #C77F83;
            color: white;
            border: none;
            font-weight: 700;
        }

        .snack-primary:hover {
            background-color: #B87578;
            color: white;
        }

        .snack-search-button {
            background-color: #FCE8E8;
            color: #B87578;
            border: none;
            font-weight: 700;
        }

        .snack-search-button:hover {
            background-color: #F8DCDC;
            color: #B87578;
        }

        .snack-reset-button {
            background-color: #FFF4E3;
            color: #98766E;
            border: none;
            font-weight: 600;
        }

        .snack-reset-button:hover {
            background-color: #FFEBCB;
            color: #98766E;
        }

        .snack-input {
            border: 1px solid #F3E3DC;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 14px;
        }

        .snack-input:focus {
            border-color: #C77F83;
            box-shadow: 0 0 0 0.2rem rgba(199, 127, 131, 0.15);
        }

        .snack-total {
            background-color: #FFF0CE;
            color: #98766E;
            border-radius: 12px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 700;
        }

        .snack-table {
            min-width: 950px;
            vertical-align: middle;
        }

        .snack-table thead th {
            background-color: #FFF9F2;
            color: #98766E;
            font-size: 11px;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 17px 15px;
            border-bottom: 1px solid #F3E3DC;
            white-space: nowrap;
        }

        .snack-table tbody td {
            padding: 17px 15px;
            border-bottom: 1px solid #F3E3DC;
            font-size: 14px;
        }

        .snack-table tbody tr:hover {
            background-color: #FFFCF8;
        }

        .product-image {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #F3E3DC;
        }

        .product-placeholder {
            width: 55px;
            height: 55px;
            background-color: #FFF0CE;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
        }

        .category-badge {
            background-color: #FCE8E8;
            color: #B87578;
        }

        .stock-available {
            background-color: #E8F4E5;
            color: #57814F;
        }

        .stock-empty {
            background-color: #FCE8E8;
            color: #B87578;
        }

        .edit-button {
            background-color: #FFF0CE;
            color: #98766E;
            border: none;
            font-weight: 700;
        }

        .edit-button:hover {
            background-color: #FFE6B5;
            color: #98766E;
        }

        .delete-button {
            background-color: #FCE8E8;
            color: #B87578;
            border: none;
            font-weight: 700;
        }

        .delete-button:hover {
            background-color: #F8DCDC;
            color: #B87578;
        }

        @media (max-width: 576px) {
            .snack-card-header {
                padding: 18px;
            }

            .snack-card-footer {
                padding: 15px 18px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid admin-container p-3 p-md-4 p-lg-5">

    <!-- HEADER -->
    <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

        <div>
            <a href="{{ route('admin.dashboard') }}" class="snack-link small">
                ← Kembali ke Dashboard
            </a>

            <h1 class="h2 fw-bold mt-3 mb-2">
                Data Produk 🍪
            </h1>

            <p class="small text-muted-snack mb-0">
                Kelola seluruh produk yang tersedia di toko SnackMart.
            </p>
        </div>

        <a href="{{ route('admin.produk.create') }}"
           class="btn snack-primary px-4 py-3 rounded-3 shadow-sm">
            + Tambah Produk
        </a>

    </header>


    <!-- MAIN CARD -->
    <section class="card snack-card overflow-hidden">

        <!-- CARD HEADER -->
        <div class="snack-card-header">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>
                    <h2 class="h5 fw-bold mb-1">
                        Katalog Produk
                    </h2>

                    <p class="small text-muted-snack mb-0">
                        Daftar camilan yang dijual di SnackMart.
                    </p>
                </div>

                <span class="snack-total">
                    Total: {{ $products->count() }} Produk
                </span>

            </div>


            <!-- SEARCH -->
            <form action="{{ route('admin.produk.index') }}"
                  method="GET"
                  class="row g-2 mt-3">

                <div class="col-12 col-md">

                    <input
                        type="text"
                        name="keyword"
                        value="{{ request('keyword') }}"
                        placeholder="Cari nama atau kategori produk..."
                        class="form-control snack-input"
                    >

                </div>

                <div class="col-12 col-sm-auto">

                    <button type="submit"
                            class="btn snack-search-button w-100 px-4 py-3 rounded-3">
                        🔍 Cari Produk
                    </button>

                </div>

                <div class="col-12 col-sm-auto">

                    <a href="{{ route('admin.produk.index') }}"
                       class="btn snack-reset-button w-100 px-4 py-3 rounded-3">
                        Reset
                    </a>

                </div>

            </form>

        </div>


        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table snack-table mb-0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)

                    <tr>

                        <!-- NOMOR -->
                        <td class="text-muted-snack">
                            {{ $loop->iteration }}
                        </td>


                        <!-- NAMA DAN GAMBAR -->
                        <td>

                            <div class="d-flex align-items-center gap-3"
                                 style="min-width:180px;">

                                @if ($product->gambar)

                                    <img
                                        src="{{ asset('storage/' . $product->gambar) }}"
                                        alt="{{ $product->nama_produk }}"
                                        class="product-image"
                                    >

                                @else

                                    <div class="product-placeholder">
                                        🍪
                                    </div>

                                @endif

                                <div>

                                    <p class="fw-bold mb-1">
                                        {{ $product->nama_produk }}
                                    </p>

                                    <p class="small text-muted-snack mb-0">
                                        ID Produk: #{{ $product->id }}
                                    </p>

                                </div>

                            </div>

                        </td>


                        <!-- KATEGORI -->
                        <td>

                            <span class="badge category-badge rounded-pill px-3 py-2">
                                {{ $product->kategori }}
                            </span>

                        </td>


                        <!-- DESKRIPSI -->
                        <td style="max-width:220px; color:#98766E;">
                            {{ \Illuminate\Support\Str::limit($product->deskripsi, 55) }}
                        </td>


                        <!-- HARGA -->
                        <td class="fw-bold text-snack text-nowrap">
                            Rp{{ number_format($product->harga, 0, ',', '.') }}
                        </td>


                        <!-- STOK -->
                        <td>

                            @if ($product->stok > 0)

                                <span class="badge stock-available rounded-pill px-3 py-2">
                                    {{ $product->stok }} Tersedia
                                </span>

                            @else

                                <span class="badge stock-empty rounded-pill px-3 py-2">
                                    Habis
                                </span>

                            @endif

                        </td>


                        <!-- AKSI -->
                        <td>

                            <div class="d-flex justify-content-center align-items-center gap-2">

                                <a href="{{ route('admin.produk.edit', $product->id) }}"
                                   class="btn edit-button btn-sm px-3 py-2">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.produk.destroy', $product->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn delete-button btn-sm px-3 py-2">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center py-5">

                            <div class="display-4 mb-3">
                                🍪
                            </div>

                            <h3 class="h5 fw-bold">
                                Belum Ada Produk
                            </h3>

                            <p class="small text-muted-snack mt-2">
                                Yuk, tambahkan camilan pertama ke katalog SnackMart!
                            </p>

                            <a href="{{ route('admin.produk.create') }}"
                               class="btn snack-primary mt-3 px-4 py-3 rounded-3">
                                + Tambah Produk
                            </a>

                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- CARD FOOTER -->
        <div class="snack-card-footer">

            <p class="small text-muted-snack mb-0">
                ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
            </p>

        </div>

    </section>

</div>

</body>
</html>