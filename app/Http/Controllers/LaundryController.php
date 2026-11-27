<?php

namespace App\Http\Controllers;

use App\Models\Laundry;
use Illuminate\Http\Request;

class LaundryController extends Controller
{
    public function index()
    {
        $laundries = Laundry::latest()->get();
        return view('admin.laundries.index', compact('laundries'));
    }

    public function create()
    {
        return view('admin.laundries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'jenis_paket' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'estimasi' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        Laundry::create($validated);

        return redirect()->route('admin.laundries.index')->with('success', 'Paket laundry berhasil ditambahkan!');
    }

    public function edit(Laundry $laundry)
    {
        return view('admin.laundries.edit', compact('laundry'));
    }

    public function update(Request $request, Laundry $laundry)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'jenis_paket' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'estimasi' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $laundry->update($validated);

        return redirect()->route('admin.laundries.index')->with('success', 'Paket laundry berhasil diperbarui!');
    }

    public function destroy(Laundry $laundry)
    {
        $laundry->delete();

        return redirect()->route('admin.laundries.index')->with('success', 'Paket laundry berhasil dihapus!');
    }
}
