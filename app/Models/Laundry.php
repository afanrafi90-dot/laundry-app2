<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laundry extends Model
{
    use HasFactory;

    protected $table = 'laundries';

    protected $fillable = [
        'nama_layanan',
        'jenis_paket',
        'harga',
        'estimasi',
        'deskripsi',
    ];

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}
