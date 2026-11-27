<?php

namespace App\Http\Controllers;

use App\Models\Laundry;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with(['pelanggan', 'laundry'])->latest()->get();
        return view('admin.pesanans.index', compact('pesanans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $laundries = Laundry::all();
        return view('admin.pesanans.create', compact('pelanggans', 'laundries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'laundry_id' => 'required|exists:laundries,id',
            'berat_atau_jumlah' => 'required|numeric|min:0.1',
            'status_pesanan' => 'required|string',
            'status_pembayaran' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);

        $laundry = Laundry::findOrFail($validated['laundry_id']);
        $validated['total_bayar'] = (int) round($validated['berat_atau_jumlah'] * $laundry->harga);
        $validated['kode_invoice'] = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $validated['user_id'] = Auth::id();

        Pesanan::create($validated);

        return redirect()->route('admin.pesanans.index')->with('success', 'Pesanan laundry berhasil dibuat!');
    }

    public function edit(Pesanan $pesanan)
    {
        $pelanggans = Pelanggan::all();
        $laundries = Laundry::all();
        return view('admin.pesanans.edit', compact('pesanan', 'pelanggans', 'laundries'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'laundry_id' => 'required|exists:laundries,id',
            'berat_atau_jumlah' => 'required|numeric|min:0.1',
            'status_pesanan' => 'required|string',
            'status_pembayaran' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'tanggal_selesai' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);

        $laundry = Laundry::findOrFail($validated['laundry_id']);
        $validated['total_bayar'] = (int) round($validated['berat_atau_jumlah'] * $laundry->harga);

        $pesanan->update($validated);

        return redirect()->route('admin.pesanans.index')->with('success', 'Pesanan berhasil diperbarui!');
    }

    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('admin.pesanans.index')->with('success', 'Pesanan berhasil dihapus!');
    }
}
