<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight flex items-center gap-2">
                    Dashboard Overview
                </h2>
                <p class="text-xs text-slate-500 mt-1">Ringkasan aktivitas operasional, performa keuangan, dan status laundry terkini.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.pesanans.create') }}"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02]">
                    <i class="fa-solid fa-plus"></i>
                    Transaksi Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Banner Welcome Modern -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-700 via-indigo-700 to-purple-800 p-8 text-white shadow-xl shadow-indigo-900/10">
                <div class="absolute -right-10 -bottom-10 opacity-10 text-white text-9xl">
                    <i class="fa-solid fa-soap"></i>
                </div>
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-xs font-semibold text-white mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Sistem Aktif & Terhubung
                    </span>
                    <h3 class="text-3xl font-extrabold tracking-tight">Selamat Datang, {{ Auth::user()->name }}! ✨</h3>
                    <p class="text-blue-100 text-sm mt-2 leading-relaxed">
                        Kelola seluruh transaksi laundry, paket layanan cuci, data pelanggan, dan unduh laporan kas harian dalam satu panel terintegrasi.
                    </p>
                </div>
            </div>

            <!-- Kartu Statistik Modern -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <!-- Total Paket -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Paket Layanan</p>
                            <h4 class="text-3xl font-black text-slate-800 mt-2">{{ $totalLaundry ?? 0 }}</h4>
                            <p class="text-[11px] text-blue-600 font-semibold mt-1">Layanan Aktif</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-jug-detergent"></i>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 to-indigo-500"></div>
                </div>

                <!-- Total Pelanggan -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pelanggan</p>
                            <h4 class="text-3xl font-black text-slate-800 mt-2">{{ $totalPelanggan ?? 0 }}</h4>
                            <p class="text-[11px] text-emerald-600 font-semibold mt-1">Member Terdaftar</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                </div>

                <!-- Total Transaksi -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pesanan</p>
                            <h4 class="text-3xl font-black text-slate-800 mt-2">{{ $totalPesanan ?? 0 }}</h4>
                            <p class="text-[11px] text-purple-600 font-semibold mt-1">Invoice Masuk</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-purple-500 to-pink-500"></div>
                </div>

                <!-- Pendapatan Lunas -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pendapatan Lunas</p>
                            <h4 class="text-2xl font-black text-slate-800 mt-2">Rp{{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h4>
                            <p class="text-[11px] text-amber-600 font-semibold mt-1">Kas Masuk</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-amber-500 to-orange-500"></div>
                </div>
            </div>

            <!-- Menu Pintas Cepat (Quick Action Cards) -->
            <div>
                <h4 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Navigasi Operasional</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <!-- Layanan Laundry -->
                    <a href="{{ route('admin.laundries.index') }}"
                        class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-blue-400 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-shirt"></i>
                            </div>
                            <h5 class="font-extrabold text-slate-900 group-hover:text-blue-600 transition-colors">Kelola Layanan</h5>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Atur daftar tarif per kg, jenis express, cuci satuan, dan estimasi waktu.</p>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-bold text-blue-600 mt-4">
                            Buka Layanan <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                        </div>
                    </a>

                    <!-- Data Pelanggan -->
                    <a href="{{ route('admin.pelanggans.index') }}"
                        class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-emerald-400 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-address-book"></i>
                            </div>
                            <h5 class="font-extrabold text-slate-900 group-hover:text-emerald-600 transition-colors">Data Pelanggan</h5>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Kelola kontak WhatsApp, nama pelanggan, dan riwayat alamat antar-jemput.</p>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-bold text-emerald-600 mt-4">
                            Buka Pelanggan <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                        </div>
                    </a>

                    <!-- Kasir / Pesanan -->
                    <a href="{{ route('admin.pesanans.index') }}"
                        class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-purple-400 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-cash-register"></i>
                            </div>
                            <h5 class="font-extrabold text-slate-900 group-hover:text-purple-600 transition-colors">Kelola Pesanan</h5>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Update status pengerjaan cuci, ganti status pembayaran, dan cetak invoice.</p>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-bold text-purple-600 mt-4">
                            Buka Kasir <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                        </div>
                    </a>

                    <!-- Laporan Keuangan -->
                    <a href="{{ route('admin.laporan.index') }}"
                        class="bg-white p-6 rounded-2xl border border-slate-200/80 hover:border-amber-400 shadow-sm hover:shadow-lg transition-all duration-300 group flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl mb-4 group-hover:scale-110 transition-transform">
                                <i class="fa-solid fa-file-invoice-dollar"></i>
                            </div>
                            <h5 class="font-extrabold text-slate-900 group-hover:text-amber-600 transition-colors">Laporan Keuangan</h5>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Rekap pendapatan lunas, filter transaksi, dan cetak berkas laporan.</p>
                        </div>
                        <div class="flex items-center gap-1 text-xs font-bold text-amber-600 mt-4">
                            Lihat Laporan <i class="fa-solid fa-arrow-right text-[10px] group-hover:translate-x-1 transition-transform"></i>
                        </div>
                    </a>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
