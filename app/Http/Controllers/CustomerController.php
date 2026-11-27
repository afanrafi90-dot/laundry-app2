<?php

namespace App\Http\Controllers;

use App\Models\Laundry;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Tampilan Dashboard / Halaman Utama Customer
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $laundries = Laundry::all();

        // Cari riwayat pesanan milik customer ini (berdasarkan user_id atau pencocokan nama/nohp)
        $pesanans = Pesanan::with(['laundry', 'pelanggan'])
            ->where('user_id', $user->id)
            ->orWhereHas('pelanggan', function ($q) use ($user) {
                $q->where('nama_pelanggan', 'LIKE', '%' . $user->name . '%');
            })
            ->latest()
            ->get();

        return view('customer.dashboard', compact('user', 'laundries', 'pesanans'));
    }

    /**
     * Form Customer Buat Pesanan / Order Laundry Online
     */
    public function createOrder()
    {
        $laundries = Laundry::all();
        $user = Auth::user();

        // Cek data pelanggan yang sudah ada
        $pelanggan = Pelanggan::where('nama_pelanggan', $user->name)->first();

        return view('customer.order', compact('laundries', 'user', 'pelanggan'));
    }

    /**
     * Simpan Order Laundry Mandiri oleh Customer
     */
    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'nullable|string',
            'laundry_id' => 'required|exists:laundries,id',
            'estimasi_berat' => 'required|numeric|min:0.5',
            'catatan' => 'nullable|string',
        ]);

        $user = Auth::user();

        // Cari atau buat profil pelanggan
        $pelanggan = Pelanggan::firstOrCreate(
            ['nama_pelanggan' => $validated['nama_pelanggan']],
            [
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'] ?? null,
            ]
        );

        // Jika nomor hp / alamat di-update
        $pelanggan->update([
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'] ?? $pelanggan->alamat,
        ]);

        $laundry = Laundry::findOrFail($validated['laundry_id']);
        $totalBayar = (int) round($validated['estimasi_berat'] * $laundry->harga);
        $kodeInvoice = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        Pesanan::create([
            'kode_invoice' => $kodeInvoice,
            'pelanggan_id' => $pelanggan->id,
            'laundry_id' => $laundry->id,
            'user_id' => $user->id,
            'berat_atau_jumlah' => $validated['estimasi_berat'],
            'total_bayar' => $totalBayar,
            'status_pesanan' => 'Baru',
            'status_pembayaran' => 'Belum Lunas',
            'tanggal_masuk' => date('Y-m-d'),
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('customer.dashboard')->with('success', 'Pesanan laundry Anda berhasil dibuat dengan invoice: ' . $kodeInvoice);
    }

    /**
     * Lacak Pesanan / Cek Status Laundry berdasarkan No Invoice (Bisa diakses publik atau customer)
     */
    public function track(Request $request)
    {
        $invoice = $request->input('invoice');
        $pesanan = null;

        if ($invoice) {
            $pesanan = Pesanan::with(['laundry', 'pelanggan'])
                ->where('kode_invoice', trim($invoice))
                ->first();
        }

        return view('customer.track', compact('pesanan', 'invoice'));
    }
}
