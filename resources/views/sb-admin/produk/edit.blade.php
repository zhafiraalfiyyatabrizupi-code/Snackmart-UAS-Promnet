<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - SnackMart</title>

    @vite('resources/js/app.js')

    <style>
        body {
            background-color: #FFF9F0;
            color: #805B55;
        }

        .page-title {
            color: #805B55;
            font-weight: 700;
        }

        .text-soft {
            color: #A98B80;
        }

        .card-form {
            background-color: white;
            border: 1px solid #F2D9D5;
            border-radius: 20px;
        }

        .form-label {
            color: #805B55;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            border-color: #EAD9D0;
            border-radius: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #D99A91;
            box-shadow: 0 0 0 0.2rem rgba(217, 154, 145, 0.2);
        }

        .btn-save {
            background-color: #D99A91;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-save:hover {
            background-color: #C77F77;
            color: white;
        }

        .btn-cancel {
            background-color: #FFF0CE;
            color: #805B55;
            border: none;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-cancel:hover {
            background-color: #F8E5B5;
            color: #805B55;
        }

        .product-image {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #F2D9D5;
        }
    </style>
</head>

<body>

    <div class="container py-5">

        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">

                <!-- JUDUL HALAMAN -->
                <div class="mb-4">

                    <a href="{{ route('admin.produk.index') }}"
                       class="text-decoration-none"
                       style="color: #A96F68;">
                        ← Kembali ke Data Produk
                    </a>

                    <h1 class="page-title mt-3">
                        Edit Produk 🍪
                    </h1>

                    <p class="text-soft">
                        Perbarui informasi produk SnackMart.
                    </p>

                </div>

                <!-- FORM EDIT -->
                <div class="card card-form shadow-sm">
                    <div class="card-body p-4 p-md-5">

                        <form action="{{ route('admin.produk.update', $product->id) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            <!-- NAMA PRODUK -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Nama Produk
                                </label>

                                <input type="text"
                                       name="nama_produk"
                                       value="{{ old('nama_produk', $product->nama_produk) }}"
                                       class="form-control"
                                       required>

                                @error('nama_produk')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- KATEGORI -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Kategori
                                </label>

                                <select name="kategori"
                                        class="form-select"
                                        required>

                                    <option value="">Pilih Kategori</option>

                                    @foreach (['Keripik', 'Cookies', 'Cokelat', 'Permen', 'Lainnya'] as $kategori)

                                        <option value="{{ $kategori }}"
                                            {{ old('kategori', $product->kategori) == $kategori ? 'selected' : '' }}>
                                            {{ $kategori }}
                                        </option>

                                    @endforeach

                                </select>

                                @error('kategori')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- DESKRIPSI -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Deskripsi Produk
                                </label>

                                <textarea name="deskripsi"
                                          rows="4"
                                          class="form-control">{{ old('deskripsi', $product->deskripsi) }}</textarea>

                                @error('deskripsi')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- HARGA DAN STOK -->
                            <div class="row mb-4">

                                <div class="col-12 col-md-6 mb-3 mb-md-0">

                                    <label class="form-label">
                                        Harga (Rp)
                                    </label>

                                    <input type="number"
                                           name="harga"
                                           value="{{ old('harga', $product->harga) }}"
                                           class="form-control"
                                           min="0"
                                           required>

                                    @error('harga')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                                <div class="col-12 col-md-6">

                                    <label class="form-label">
                                        Stok
                                    </label>

                                    <input type="number"
                                           name="stok"
                                           min="0"
                                           value="{{ old('stok', $product->stok) }}"
                                           class="form-control"
                                           required>

                                    @error('stok')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                            <!-- GAMBAR LAMA -->
                            <div class="mb-4">

                                <label class="form-label d-block">
                                    Gambar Produk Saat Ini
                                </label>

                                @if ($product->gambar)

                                    <img src="{{ asset('storage/' . $product->gambar) }}"
                                         alt="{{ $product->nama_produk }}"
                                         class="product-image">

                                @else

                                    <p class="text-soft small">
                                        Belum ada gambar produk.
                                    </p>

                                @endif

                            </div>

                            <!-- GANTI GAMBAR -->
                            <div class="mb-4">

                                <label class="form-label">
                                    Ganti Gambar Produk (Opsional)
                                </label>

                                <input type="file"
                                       name="gambar"
                                       accept="image/*"
                                       class="form-control">

                                <small class="text-soft">
                                    Kosongkan jika ingin tetap menggunakan gambar lama.
                                </small>

                                @error('gambar')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <!-- TOMBOL -->
                            <div class="d-flex flex-wrap gap-2 mt-4">

                                <button type="submit" class="btn btn-save px-4 py-2">
                                    Simpan Perubahan
                                </button>

                                <a href="{{ route('admin.produk.index') }}"
                                   class="btn btn-cancel px-4 py-2">
                                    Batal
                                </a>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>

</body>
</html>