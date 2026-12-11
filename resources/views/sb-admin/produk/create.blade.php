<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F2;
            color: #684D4A;
        }

        .form-container {
            max-width: 850px;
        }

        .form-card {
            background: white;
            border: 1px solid #F3E3DC;
            border-radius: 22px;
            box-shadow: 0 5px 18px rgba(174,119,105,.08);
        }

        .page-title {
            color: #805B55;
        }

        .text-muted-snack {
            color: #A98A83;
        }

        .form-label {
            color: #805B55;
            font-weight: 700;
        }

        .form-control, .form-select {
            border-color: #EAD9D0;
            border-radius: 11px;
            padding: 12px 14px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #D99A91;
            box-shadow: 0 0 0 .2rem rgba(217,154,145,.2);
        }

        .btn-save {
            background: #D99A91;
            color: white;
            border: none;
            font-weight: 700;
        }

        .btn-save:hover {
            background: #C77F77;
            color: white;
        }

        .btn-cancel {
            background: #FFF0CE;
            color: #805B55;
            font-weight: 700;
            border: none;
        }

        .btn-cancel:hover {
            background: #F8E5B5;
            color: #805B55;
        }

        .back-link {
            color: #A96F68;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            color: #C77F77;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <main class="container form-container py-5">

        <!-- JUDUL HALAMAN -->
        <div class="mb-4">

            <a href="{{ route('admin.produk.index') }}" class="back-link">
                ← Kembali ke Data Produk
            </a>

            <h1 class="h2 fw-bold page-title mt-4">
                Tambah Produk Baru 🍪
            </h1>

            <p class="text-muted-snack mt-2">
                Tambahkan camilan favorit ke katalog SnackMart.
            </p>

        </div>


        <!-- FORM PRODUK -->
        <div class="card form-card">

            <div class="card-body p-4 p-md-5">

                <form action="{{ route('admin.produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <!-- NAMA PRODUK -->
                    <div class="mb-4">

                        <label class="form-label">
                            Nama Produk
                        </label>

                        <input type="text"
                               name="nama_produk"
                               value="{{ old('nama_produk') }}"
                               class="form-control"
                               placeholder="Contoh: Cookies Choco Chip">

                        @error('nama_produk')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- KATEGORI -->
                    <div class="mb-4">

                        <label class="form-label">
                            Kategori
                        </label>

                        <select name="kategori" class="form-select">

                            <option value="">Pilih Kategori</option>

                            <option value="Keripik" {{ old('kategori') == 'Keripik' ? 'selected' : '' }}>
                                Keripik
                            </option>

                            <option value="Cookies" {{ old('kategori') == 'Cookies' ? 'selected' : '' }}>
                                Cookies
                            </option>

                            <option value="Cokelat" {{ old('kategori') == 'Cokelat' ? 'selected' : '' }}>
                                Cokelat
                            </option>

                            <option value="Permen" {{ old('kategori') == 'Permen' ? 'selected' : '' }}>
                                Permen
                            </option>

                            <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>
                                Lainnya
                            </option>

                        </select>

                        @error('kategori')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- DESKRIPSI -->
                    <div class="mb-4">

                        <label class="form-label">
                            Deskripsi Produk
                        </label>

                        <textarea name="deskripsi"
                                  rows="4"
                                  class="form-control"
                                  placeholder="Jelaskan produk yang dijual...">{{ old('deskripsi') }}</textarea>

                        @error('deskripsi')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- HARGA DAN STOK -->
                    <div class="row g-4 mb-4">

                        <div class="col-12 col-md-6">

                            <label class="form-label">
                                Harga (Rp)
                            </label>

                            <input type="number"
                                   name="harga"
                                   value="{{ old('harga') }}"
                                   class="form-control"
                                   placeholder="15000">

                            @error('harga')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                        </div>


                        <div class="col-12 col-md-6">

                            <label class="form-label">
                                Stok
                            </label>

                            <input type="number"
                                   name="stok"
                                   value="{{ old('stok') }}"
                                   class="form-control"
                                   placeholder="20">

                            @error('stok')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>


                    <!-- GAMBAR -->
                    <div class="mb-4">

                        <label class="form-label">
                            Gambar Produk
                        </label>

                        <input type="file"
                               name="gambar"
                               accept="image/*"
                               class="form-control">

                        @error('gambar')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- TOMBOL -->
                    <div class="d-flex flex-wrap gap-3 mt-4">

                        <button type="submit"
                                class="btn btn-save px-4 py-3 rounded-3">
                            Simpan Produk
                        </button>

                        <a href="{{ route('admin.produk.index') }}"
                           class="btn btn-cancel px-4 py-3 rounded-3">
                            Batal
                        </a>

                    </div>

                </form>

            </div>
        </div>

        <footer class="text-center text-muted-snack small mt-4">
            ©️ 2026 SnackMart · Sweet Bites, Happy Days 🍓
        </footer>

    </main>

</body>
</html>