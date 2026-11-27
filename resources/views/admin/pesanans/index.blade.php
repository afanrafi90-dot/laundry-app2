<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight flex items-center gap-2">
                    Transaksi & Kasir Laundry
                </h2>
                <p class="text-xs text-slate-500 mt-1">Kelola invoice cucian, progres pengerjaan, dan pelunasan kasir.</p>
            </div>
            <a href="{{ route('admin.pesanans.create') }}"
                class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl shadow-md shadow-purple-500/20 transition-all hover:scale-[1.02]">
                <i class="fa-solid fa-plus"></i>
                Buat Transaksi Baru
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm flex items-center gap-3 shadow-sm">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                                <th class="py-4 px-5">Invoice</th>
                                <th class="py-4 px-5">Pelanggan</th>
                                <th class="py-4 px-5">Layanan</th>
                                <th class="py-4 px-5">Berat / Qty</th>
                                <th class="py-4 px-5">Total Biaya</th>
                                <th class="py-4 px-5">Status Cuci</th>
                                <th class="py-4 px-5">Pembayaran</th>
                                <th class="py-4 px-5">Tgl Masuk</th>
                                <th class="py-4 px-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($pesanans as $pesanan)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-4 px-5 font-mono font-bold text-blue-600">
                                        {{ $pesanan->kode_invoice }}
                                    </td>
                                    <td class="py-4 px-5">
                                        <div class="font-bold text-slate-800">{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</div>
                                        <div class="text-xs text-slate-400"><i class="fa-brands fa-whatsapp text-emerald-500 mr-1"></i>{{ $pesanan->pelanggan->no_hp ?? '' }}</div>
                                    </td>
                                    <td class="py-4 px-5">
                                        <div class="font-semibold text-slate-800">{{ $pesanan->laundry->nama_layanan ?? '-' }}</div>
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
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Baru
                                            </span>
                                        @elseif($pesanan->status_pesanan == 'Proses')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Sedang Dicuci
                                            </span>
                                        @elseif($pesanan->status_pesanan == 'Selesai')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Siap Ambil
                                            </span>
                                        @elseif($pesanan->status_pesanan == 'Diambil')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Diambil
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5">
                                        @if($pesanan->status_pembayaran == 'Lunas')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-black bg-emerald-100 text-emerald-800">
                                                <i class="fa-solid fa-check text-[10px]"></i> LUNAS
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md text-xs font-black bg-rose-100 text-rose-800">
                                                <i class="fa-regular fa-clock text-[10px]"></i> BELUM
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-slate-500 text-xs">
                                        {{ \Carbon\Carbon::parse($pesanan->tanggal_masuk)->format('d M Y') }}
                                    </td>
                                    <td class="py-4 px-5 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="{{ route('admin.pesanans.edit', $pesanan->id) }}"
                                                class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition">
                                                <i class="fa-solid fa-pen text-xs"></i>
                                            </a>
                                            <form action="{{ route('admin.pesanans.destroy', $pesanan->id) }}" method="POST" class="inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-12 text-center text-slate-400">
                                        <i class="fa-solid fa-receipt text-4xl mb-3 block text-slate-300"></i>
                                        Belum ada riwayat transaksi pesanan laundry.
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
