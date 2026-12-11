<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    // Menampilkan data transaksi
    public function index()
    {
        $penjualans = Penjualan::all();

        return view('sb-admin.penjualan.index', compact('penjualans'));
    }

    // Menampilkan laporan penjualan
    public function laporan()
    {
        $penjualans = Penjualan::orderBy('tanggal_penjualan', 'desc')->get();

        $totalTransaksi = Penjualan::distinct('kode_transaksi')
            ->count('kode_transaksi');

        $totalPendapatan = Penjualan::sum('total_harga');

        $totalProdukTerjual = Penjualan::sum('jumlah');

        return view('sb-admin.penjualan.laporan', compact(
            'penjualans',
            'totalTransaksi',
            'totalPendapatan',
            'totalProdukTerjual'
        ));
    }
}