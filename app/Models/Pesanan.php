<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';

    protected $fillable = [
        'kode_invoice',
        'pelanggan_id',
        'laundry_id',
        'user_id',
        'berat_atau_jumlah',
        'total_bayar',
        'status_pesanan',
        'status_pembayaran',
        'tanggal_masuk',
        'tanggal_selesai',
        'catatan',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function laundry()
    {
        return $this->belongsTo(Laundry::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
