<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight flex items-center gap-2">
                    Portal Pelanggan
                </h2>
                <p class="text-xs text-slate-500 mt-1">Pantau status pengerjaan cucian Anda dan lakukan pemesanan secara online.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('customer.track') }}"
                    class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl border border-slate-200 shadow-sm transition">
                    <i class="fa-solid fa-magnifying-glass text-blue-600"></i>
                    Cek Invoice
                </a>
                <a href="{{ route('customer.order') }}"
                    class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02]">
                    <i class="fa-solid fa-plus"></i>
                    Pesan Laundry
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl text-sm flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl"></i>
                    <div>
                        <p class="font-bold">Pesanan Berhasil!</p>
                        <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Hero Banner Customer -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-indigo-600 to-indigo-900 p-8 sm:p-10 text-white shadow-xl shadow-blue-900/15">
                <div class="absolute -right-12 -bottom-12 opacity-10 text-9xl text-white">
                    <i class="fa-solid fa-shirt"></i>
                </div>
                <div class="relative z-10 max-w-xl">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-md text-xs font-bold tracking-wide uppercase mb-4 text-blue-100">
                        <i class="fa-solid fa-sparkles text-amber-300"></i> LaundryApp Service
                    </span>
                    <h3 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Hai, {{ $user->name }}! 👋</h3>
                    <p class="text-blue-100 text-sm mt-3 leading-relaxed">
                        Cucian Anda kami tangani dengan deterjen ramah serat kain, pelembut higienis, dan setrika uap rapi. Cek proses cucian Anda langsung di bawah ini.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('customer.order') }}"
                            class="bg-white hover:bg-blue-50 text-blue-700 font-extrabold text-xs uppercase tracking-wider px-5 py-3 rounded-xl shadow-md transition-all hover:scale-105 inline-flex items-center gap-2">
                            <i class="fa-solid fa-basket-shopping"></i> Pesan Laundry Sekarang
                        </a>
                        <a href="{{ route('customer.track') }}"
                            class="bg-white/10 hover:bg-white/20 backdrop-blur-md text-white font-bold text-xs uppercase tracking-wider px-5 py-3 rounded-xl transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-receipt"></i> Lacak Invoice
                        </a>
                    </div>
                </div>
            </div>

            <!-- Katalog Paket Laundry -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h4 class="text-lg font-extrabold text-slate-900 tracking-tight">Katalog Paket & Harga</h4>
                        <p class="text-xs text-slate-500">Pilih jenis layanan yang paling sesuai dengan kebutuhan pakaian Anda.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    @forelse($laundries as $laundry)
                        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                            <div>
                                <div class="flex justify-between items-start mb-3">
                                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-extrabold uppercase tracking-wide bg-blue-50 text-blue-700 border border-blue-200">
                                        {{ $laundry->jenis_paket }}
                                    </span>
                                    <div class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 group-hover:text-blue-600 flex items-center justify-center transition-colors">
                                        <i class="fa-solid fa-jug-detergent text-sm"></i>
                                    </div>
                                </div>
                                <h5 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $laundry->nama_layanan }}</h5>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $laundry->deskripsi ?? 'Proses higienis, bersih wangi, dan aman untuk serat kain.' }}</p>
                                
                                <div class="mt-4 flex items-center gap-1.5 text-xs text-slate-500 font-medium">
                                    <i class="fa-regular fa-clock text-slate-400"></i>
                                    Estimasi: <span class="font-bold text-slate-700">{{ $laundry->estimasi }}</span>
                                </div>
                            </div>

                            <div class="pt-5 border-t border-slate-100 mt-5 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Tarif</span>
                                    <div class="text-xl font-black text-slate-900">
                                        Rp{{ number_format($laundry->harga, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-slate-400">/{{ $laundry->jenis_paket == 'Kiloan' ? 'kg' : 'item' }}</span>
                                    </div>
                                </div>
                                <a href="{{ route('customer.order') }}"
                                    class="w-9 h-9 rounded-xl bg-blue-600 hover:bg-blue-700 text-white flex items-center justify-center shadow-md shadow-blue-500/20 transition-transform group-hover:scale-110">
                                    <i class="fa-solid fa-arrow-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-3 text-center py-8 text-slate-400">
                            Belum ada paket laundry yang tersedia saat ini.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Tabel Riwayat & Status Pengerjaan Customer -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h4 class="text-lg font-extrabold text-slate-900 tracking-tight">Riwayat & Status Cucian Anda</h4>
                        <p class="text-xs text-slate-500 mt-0.5">Daftar semua pakaian yang sedang dicuci atau telah selesai.</p>
                    </div>
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1 rounded-full">
                        {{ $pesanans->count() }} Pesanan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                                <th class="py-4 px-5">No. Invoice</th>
                                <th class="py-4 px-5">Paket Layanan</th>
                                <th class="py-4 px-5">Jumlah/Berat</th>
                                <th class="py-4 px-5">Total Biaya</th>
                                <th class="py-4 px-5">Status Cuci</th>
                                <th class="py-4 px-5">Pembayaran</th>
                                <th class="py-4 px-5">Tgl Masuk</th>
                                <th class="py-4 px-5 text-center">Tracking</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($pesanans as $pesanan)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-4 px-5 font-mono font-bold text-blue-600">
                                        {{ $pesanan->kode_invoice }}
                                    </td>
                                    <td class="py-4 px-5">
                                        <div class="font-bold text-slate-800">{{ $pesanan->laundry->nama_layanan ?? '-' }}</div>
                                        <span class="text-[10px] text-slate-400 font-semibold uppercase">{{ $pesanan->laundry->jenis_paket ?? '' }}</span>
                                    </td>
                                    <td class="py-4 px-5 font-semibold text-slate-700">
                                        {{ (float)$pesanan->berat_atau_jumlah }} {{ $pesanan->laundry && $pesanan->laundry->jenis_paket == 'Kiloan' ? 'Kg' : 'Item' }}
                                    </td>
                                    <td class="py-4 px-5 font-black text-slate-900">
                                        Rp{{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-5">
                                        @if($pesanan->status_pesanan == 'Baru')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Baru Diterima
                                            </span>
                                        @elseif($pesanan->status_pesanan == 'Proses')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Sedang Dicuci
                                            </span>
                                        @elseif($pesanan->status_pesanan == 'Selesai')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Siap Diambil
                                            </span>
                                        @elseif($pesanan->status_pesanan == 'Diambil')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Sudah Diambil
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5">
                                        @if($pesanan->status_pembayaran == 'Lunas')
                                            <span class="text-xs font-black text-emerald-600 flex items-center gap-1">
                                                <i class="fa-solid fa-circle-check"></i> Lunas
                                            </span>
                                        @else
                                            <span class="text-xs font-black text-rose-600 flex items-center gap-1">
                                                <i class="fa-solid fa-clock"></i> Belum Lunas
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-slate-500 text-xs">
                                        {{ \Carbon\Carbon::parse($pesanan->tanggal_masuk)->format('d M Y') }}
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <a href="{{ route('customer.track', ['invoice' => $pesanan->kode_invoice]) }}"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-blue-50 text-blue-600 hover:bg-blue-100 transition">
                                            <i class="fa-solid fa-magnifying-glass text-[10px]"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12 text-center text-slate-400">
                                        <i class="fa-solid fa-shirt text-4xl mb-3 block text-slate-300"></i>
                                        Anda belum memiliki riwayat cucian laundry.
                                        <div class="mt-3">
                                            <a href="{{ route('customer.order') }}" class="font-bold text-blue-600 hover:underline text-xs uppercase tracking-wider">
                                                + Pesan Laundry Pertama Anda
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
