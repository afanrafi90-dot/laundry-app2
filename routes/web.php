<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LaundryController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfileController;
use App\Models\Laundry;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Halaman Depan Publik
Route::get('/', function () {
    $laundries = Laundry::all();
    return view('welcome', compact('laundries'));
});

// Fitur Lacak Status Laundry (Publik & Customer)
Route::get('/track', [CustomerController::class, 'track'])->name('customer.track');

// Redirection Dashboard Sesuai Role
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('customer.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route Area Customer (User Auth)
Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/order', [CustomerController::class, 'createOrder'])->name('order');
    Route::post('/order', [CustomerController::class, 'storeOrder'])->name('order.store');
});

// Route Khusus Profil & Akun
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route Area Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $totalLaundry = Laundry::count();
        $totalPelanggan = Pelanggan::count();
        $totalPesanan = Pesanan::count();
        $totalPendapatan = Pesanan::where('status_pembayaran', 'Lunas')->sum('total_bayar');

        return view('admin.dashboard', compact('totalLaundry', 'totalPelanggan', 'totalPesanan', 'totalPendapatan'));
    })->name('dashboard');

    Route::resource('laundries', LaundryController::class);
    Route::resource('pelanggans', PelangganController::class);
    Route::resource('pesanans', PesananController::class);

    Route::get('/laporan', function () {
        $pesanans = Pesanan::with(['pelanggan', 'laundry'])->latest()->get();
        $totalPendapatan = Pesanan::where('status_pembayaran', 'Lunas')->sum('total_bayar');
        return view('admin.laporan.index', compact('pesanans', 'totalPendapatan'));
    })->name('laporan.index');
});

// Alias links untuk backward compatibility
Route::middleware('auth')->group(function () {
    Route::get('/admin/customers', fn() => redirect()->route('admin.pelanggans.index'))->name('customers.index');
    Route::get('/admin/jadwals', fn() => redirect()->route('admin.pesanans.index'))->name('jadwals.index');
    Route::get('/admin/laundries-alias', fn() => redirect()->route('admin.laundries.index'))->name('laundries.index');
});

require __DIR__.'/auth.php';
