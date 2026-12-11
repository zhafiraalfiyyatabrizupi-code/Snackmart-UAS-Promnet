<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan semua produk dan mencari produk
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $products = Product::when($keyword, function ($query) use ($keyword) {

            $query->where('nama_produk', 'like', "%{$keyword}%")
                  ->orWhere('kategori', 'like', "%{$keyword}%");

        })->get();

        return view('sb-admin.produk.index', compact('products'));
    }

    // Form tambah produk
    public function create()
    {
        return view('sb-admin.produk.create');
    }

    // Menyimpan produk
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.produk.index');
    }

    // Form edit produk
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        return view('sb-admin.produk.edit', compact('product'));
    }

    // Memperbarui produk
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'nama_produk' => 'required',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'gambar' => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {

            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.produk.index');
    }

    // Menghapus produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('admin.produk.index');
    }
}