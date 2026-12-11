<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'nama_pembeli',
        'nama_produk',
        'jumlah',
        'harga',
        'total_harga',
        'tanggal_penjualan',
        'status'
    ];
}