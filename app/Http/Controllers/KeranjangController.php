<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Penjualan;

class KeranjangController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $keranjang = session()->get('keranjang', []);

        return view('user.keranjang', compact('keranjang'));
    }

    // Menambahkan produk ke keranjang
    public function tambah(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $jumlah = $request->jumlah;

        if ($product->stok <= 0) {
            return back()->with('error', 'Stok produk habis!');
        }

        $keranjang = session()->get('keranjang', []);

        $jumlahSebelumnya = isset($keranjang[$id])
            ? $keranjang[$id]['jumlah']
            : 0;

        if (($jumlahSebelumnya + $jumlah) > $product->stok) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia!');
        }

        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah'] += $jumlah;
        } else {
            $keranjang[$id] = [
                'nama_produk' => $product->nama_produk,
                'harga' => $product->harga,
                'gambar' => $product->gambar,
                'jumlah' => $jumlah
            ];
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('user.beranda')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // Menambah jumlah produk di keranjang
    public function tambahJumlah($id)
    {
        $product = Product::findOrFail($id);

        $keranjang = session()->get('keranjang', []);

        if (!isset($keranjang[$id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang!');
        }

        if ($keranjang[$id]['jumlah'] >= $product->stok) {
            return back()->with('error', 'Jumlah sudah mencapai batas stok!');
        }

        $keranjang[$id]['jumlah']++;

        session()->put('keranjang', $keranjang);

        return redirect()->route('keranjang.index')
            ->with('success', 'Jumlah produk berhasil ditambahkan!');
    }

    // Mengurangi jumlah produk di keranjang
    public function kurangiJumlah($id)
    {
        $keranjang = session()->get('keranjang', []);

        if (!isset($keranjang[$id])) {
            return back()->with('error', 'Produk tidak ditemukan di keranjang!');
        }

        if ($keranjang[$id]['jumlah'] > 1) {
            $keranjang[$id]['jumlah']--;

            session()->put('keranjang', $keranjang);

            return redirect()->route('keranjang.index')
                ->with('success', 'Jumlah produk berhasil dikurangi!');
        }

        return back()->with('error', 'Jumlah minimal 1. Gunakan tombol Hapus untuk menghapus produk.');
    }

    // Menghapus seluruh produk dari keranjang
    public function hapus($id)
    {
        $keranjang = session()->get('keranjang', []);

        if (isset($keranjang[$id])) {
            unset($keranjang[$id]);
        }

        session()->put('keranjang', $keranjang);

        return redirect()->route('keranjang.index')
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    // Checkout dan menyimpan transaksi
    public function checkout()
    {
        $keranjang = session()->get('keranjang', []);

        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang masih kosong!');
        }

        // Memeriksa stok produk
        foreach ($keranjang as $id => $item) {
            $product = Product::findOrFail($id);

            if ($product->stok < $item['jumlah']) {
                return back()->with('error', 'Stok ' . $product->nama_produk . ' tidak mencukupi!');
            }
        }

        // Membuat kode transaksi
        $kodeTransaksi = 'TRX' . date('YmdHis');

        // Menyimpan transaksi dan mengurangi stok
        foreach ($keranjang as $id => $item) {
            $product = Product::findOrFail($id);

            Penjualan::create([
                'kode_transaksi' => $kodeTransaksi,
                'nama_pembeli' => auth()->user()->name,
                'nama_produk' => $product->nama_produk,
                'jumlah' => $item['jumlah'],
                'harga' => $product->harga,
                'total_harga' => $product->harga * $item['jumlah'],
                'tanggal_penjualan' => date('Y-m-d'),
                'status' => 'Selesai'
            ]);

            $product->stok = $product->stok - $item['jumlah'];
            $product->save();
        }

        // Mengosongkan keranjang
        session()->forget('keranjang');

        return redirect()->route('user.beranda')
            ->with('success', 'Checkout berhasil! Terima kasih sudah berbelanja.');
    }
}