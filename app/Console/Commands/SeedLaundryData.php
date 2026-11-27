<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Laundry;
use App\Models\Pelanggan;
use App\Models\Pesanan;

class SeedLaundryData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'laundry:seed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed contoh data laundry';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (Laundry::count() == 0) {
            $l1 = Laundry::create([
                'nama_layanan' => 'Cuci Kering Setrika',
                'jenis_paket' => 'Kiloan',
                'harga' => 7000,
                'estimasi' => '2 Hari',
                'deskripsi' => 'Pakaian dicuci bersih, dikeringkan, dan disetrika rapi wangi'
            ]);

            $l2 = Laundry::create([
                'nama_layanan' => 'Cuci Kilat Express',
                'jenis_paket' => 'Express',
                'harga' => 12000,
                'estimasi' => '1 Hari',
                'deskripsi' => 'Selesai cepat dalam 24 jam'
            ]);

            $l3 = Laundry::create([
                'nama_layanan' => 'Cuci Bed Cover Besar',
                'jenis_paket' => 'Bed Cover',
                'harga' => 25000,
                'estimasi' => '3 Hari',
                'deskripsi' => 'Cuci bersih dan harum untuk selimut/bed cover'
            ]);
        } else {
            $l1 = Laundry::first();
            $l3 = Laundry::latest()->first();
        }

        if (Pelanggan::count() == 0) {
            $p1 = Pelanggan::create([
                'nama_pelanggan' => 'Ibu Siti Aminah',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Mawar No. 10'
            ]);

            $p2 = Pelanggan::create([
                'nama_pelanggan' => 'Pak Budi Prasetyo',
                'no_hp' => '085712345678',
                'alamat' => 'Perum Griya Indah Blok B4'
            ]);
        } else {
            $p1 = Pelanggan::first();
            $p2 = Pelanggan::latest()->first();
        }

        if (Pesanan::count() == 0) {
            Pesanan::create([
                'kode_invoice' => 'INV-' . date('Ymd') . '-0001',
                'pelanggan_id' => $p1->id,
                'laundry_id' => $l1->id,
                'berat_atau_jumlah' => 4.5,
                'total_bayar' => 31500,
                'status_pesanan' => 'Proses',
                'status_pembayaran' => 'Lunas',
                'tanggal_masuk' => date('Y-m-d'),
                'catatan' => 'Pakaian kantor harap disetrika licin'
            ]);

            Pesanan::create([
                'kode_invoice' => 'INV-' . date('Ymd') . '-0002',
                'pelanggan_id' => $p2->id,
                'laundry_id' => $l3->id,
                'berat_atau_jumlah' => 1,
                'total_bayar' => 25000,
                'status_pesanan' => 'Baru',
                'status_pembayaran' => 'Belum Lunas',
                'tanggal_masuk' => date('Y-m-d'),
                'catatan' => 'Bed cover warna biru navy'
            ]);
        }

        $this->info('Data contoh laundry berhasil dimasukkan!');
        return 0;
    }
}
