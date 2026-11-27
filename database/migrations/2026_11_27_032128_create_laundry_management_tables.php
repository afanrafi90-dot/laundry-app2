<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Layanan Laundry / Paket Laundry
        Schema::create('laundries', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan'); // misal: Cuci Kering, Cuci Setrika, Bed Cover
            $table->string('jenis_paket')->default('Kiloan'); // Kiloan, Satuan, Express
            $table->integer('harga'); // harga per kg / satuan
            $table->string('estimasi')->default('2-3 Hari'); // estimasi pengerjaan
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        // 2. Data Pelanggan
        Schema::create('pelanggans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pelanggan');
            $table->string('no_hp', 20);
            $table->text('alamat')->nullable();
            $table->timestamps();
        });

        // 3. Transaksi / Pesanan Laundry
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_invoice')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggans')->cascadeOnDelete();
            $table->foreignId('laundry_id')->constrained('laundries')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('berat_atau_jumlah', 8, 2)->default(1); // berat dlm kg atau qty
            $table->integer('total_bayar');
            $table->string('status_pesanan')->default('Baru'); // Baru, Proses, Selesai, Diambil
            $table->string('status_pembayaran')->default('Belum Lunas'); // Belum Lunas, Lunas
            $table->date('tanggal_masuk');
            $table->date('tanggal_selesai')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
        Schema::dropIfExists('pelanggans');
        Schema::dropIfExists('laundries');
    }
};
