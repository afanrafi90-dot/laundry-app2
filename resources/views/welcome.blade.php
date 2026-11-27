<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaundryApp - Solusi Laundry Modern, Cepat & Higienis</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="h-full bg-white text-slate-800 antialiased selection:bg-blue-600 selection:text-white">

    <!-- Navbar Floating Glass -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/25">
                    <i class="fa-solid fa-soap text-lg"></i>
                </div>
                <div class="flex flex-col">
                    <span class="font-black text-xl tracking-tight text-slate-900">Laundry<span class="text-blue-600">App</span></span>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest -mt-1">Fresh & Clean Service</span>
                </div>
            </a>

            <nav class="flex items-center gap-3 sm:gap-4">
                <a href="{{ route('customer.track') }}"
                    class="hidden sm:inline-flex items-center gap-2 text-xs font-bold text-slate-600 hover:text-blue-600 px-4 py-2 rounded-xl transition">
                    <i class="fa-solid fa-magnifying-glass text-blue-500"></i> Lacak Invoice
                </a>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition-all hover:scale-105">
                            <i class="fa-solid fa-table-columns"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-xs font-bold text-slate-700 hover:text-blue-600 px-4 py-2 rounded-xl transition">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-xs uppercase tracking-wider px-5 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition-all hover:scale-105">
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-12 pb-24 lg:pt-20 lg:pb-32 bg-gradient-to-b from-blue-50/50 via-slate-50/20 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-100/70 border border-blue-200 text-blue-800 text-xs font-bold uppercase tracking-widest mb-6">
                <i class="fa-solid fa-sparkles text-amber-500"></i> Layanan Laundry Terbaik & Higienis
            </span>

            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black text-slate-900 tracking-tight leading-[1.1] max-w-4xl mx-auto">
                Pakaian Wangi, Bersih & Rapi <br>
                <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Tanpa Perlu Repot</span>
            </h1>

            <p class="mt-6 text-slate-600 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
                Nikmati kemudahan mencuci pakaian dengan sistem modern. Cek langsung status pengerjaan cucian Anda secara real-time dan pesan antar-jemput kapan saja.
            </p>

            <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('customer.track') }}"
                    class="bg-white hover:bg-slate-50 text-slate-800 font-extrabold text-sm px-7 py-3.5 rounded-2xl border-2 border-slate-200 shadow-sm transition-all hover:scale-105 inline-flex items-center gap-2">
                    <i class="fa-solid fa-magnifying-glass text-blue-600"></i> Lacak Status Invoice
                </a>
                <a href="{{ route('customer.order') }}"
                    class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold text-sm px-8 py-3.5 rounded-2xl shadow-xl shadow-blue-500/25 transition-all hover:scale-105 inline-flex items-center gap-2">
                    <i class="fa-solid fa-basket-shopping"></i> Pesan Laundry Online
                </a>
            </div>

            <!-- Features Highlights -->
            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-4xl mx-auto">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <i class="fa-solid fa-shield-virus text-2xl text-blue-600 mb-2"></i>
                    <h4 class="font-bold text-sm text-slate-800">100% Higienis</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Deterjen anti-bakteri ramah kain</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <i class="fa-solid fa-stopwatch text-2xl text-amber-500 mb-2"></i>
                    <h4 class="font-bold text-sm text-slate-800">Tepat Waktu</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Selesai sesuai estimasi paket</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <i class="fa-solid fa-wand-magic-sparkles text-2xl text-purple-600 mb-2"></i>
                    <h4 class="font-bold text-sm text-slate-800">Setrika Uap</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Pakaian halus licin tanpa bekas</p>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <i class="fa-solid fa-truck-fast text-2xl text-emerald-600 mb-2"></i>
                    <h4 class="font-bold text-sm text-slate-800">Antar Jemput</h4>
                    <p class="text-[11px] text-slate-500 mt-1">Praktis tanpa keluar rumah</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing / Paket Layanan Section -->
    <section class="py-20 bg-slate-50/50 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Pilihan Paket Cuci</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mt-2 tracking-tight">Tarif Hemat & Transparan</h2>
                <p class="text-slate-500 text-sm mt-3">Semua paket sudah termasuk deterjen premium, pewangi wangi tahan lama, dan setrika rapi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                @forelse($laundries as $laundry)
                    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="flex justify-between items-start mb-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $laundry->jenis_paket }}
                                </span>
                                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 group-hover:text-blue-600 group-hover:bg-blue-50 flex items-center justify-center transition-colors">
                                    <i class="fa-solid fa-soap"></i>
                                </div>
                            </div>

                            <h3 class="text-xl font-extrabold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $laundry->nama_layanan }}</h3>
                            <p class="text-xs text-slate-500 mt-2 leading-relaxed">{{ $laundry->deskripsi ?? 'Cucian wangi, bersih, dan higienis dengan pewangi pilihan.' }}</p>

                            <div class="mt-6 flex items-center gap-2 text-xs text-slate-600">
                                <i class="fa-regular fa-clock text-blue-500"></i>
                                Waktu: <span class="font-bold text-slate-800">{{ $laundry->estimasi }}</span>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-100 mt-6">
                            <div class="flex items-baseline gap-1 mb-6">
                                <span class="text-3xl font-black text-slate-900">Rp{{ number_format($laundry->harga, 0, ',', '.') }}</span>
                                <span class="text-xs text-slate-400 font-semibold">/ {{ $laundry->jenis_paket == 'Kiloan' ? 'kg' : 'item' }}</span>
                            </div>

                            <a href="{{ route('customer.order') }}"
                                class="w-full block text-center bg-slate-900 hover:bg-blue-600 text-white font-extrabold text-xs uppercase tracking-wider py-3.5 rounded-xl shadow-md transition-all group-hover:scale-[1.02]">
                                Pilih Paket Ini
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12 text-slate-400">
                        Belum ada paket laundry yang didaftarkan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-12 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="font-extrabold text-slate-800">LaundryApp</span>
                <span>• Modern Laundry Platform</span>
            </div>
            <p>&copy; {{ date('Y') }} LaundryApp. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
