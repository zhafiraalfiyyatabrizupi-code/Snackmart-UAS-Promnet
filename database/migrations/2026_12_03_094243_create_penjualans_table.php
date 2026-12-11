<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi');
            $table->string('nama_pembeli');
            $table->string('nama_produk');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga', 10, 2);
            $table->decimal('total_harga', 10, 2);
            $table->date('tanggal_penjualan');
            $table->string('status')->default('Selesai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};