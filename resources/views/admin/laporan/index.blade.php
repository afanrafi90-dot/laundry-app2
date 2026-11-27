<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight flex items-center gap-2">
                    Laporan Pendapatan & Kas
                </h2>
                <p class="text-xs text-slate-500 mt-1">Rekapitulasi keuangan transaksi laundry terbayar.</p>
            </div>
            <button onclick="window.print()"
                class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl shadow-md transition-all hover:scale-[1.02]">
                <i class="fa-solid fa-print"></i>
                Cetak Laporan PDF / Print
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Card Total Pendapatan Modern -->
            <div class="bg-gradient-to-r from-amber-500 to-orange-600 rounded-2xl p-6 text-white shadow-lg shadow-amber-500/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-xs font-bold text-amber-100 uppercase tracking-widest">Total Pemasukan Kas (Lunas)</span>
                    <h3 class="text-3xl font-black mt-1">Rp{{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</h3>
                    <p class="text-xs text-amber-100 mt-1">Akumulasi seluruh transaksi laundry berstatus pembayaran Lunas.</p>
                </div>
                <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-3xl">
                    <i class="fa-solid fa-sack-dollar"></i>
                </div>
            </div>

            <!-- Tabel Transaksi Laporan -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-200 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider">
                                <th class="py-4 px-5">No</th>
                                <th class="py-4 px-5">Kode Invoice</th>
                                <th class="py-4 px-5">Tanggal Masuk</th>
                                <th class="py-4 px-5">Nama Pelanggan</th>
                                <th class="py-4 px-5">Paket Layanan</th>
                                <th class="py-4 px-5">Berat / Qty</th>
                                <th class="py-4 px-5">Status Bayar</th>
                                <th class="py-4 px-5 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($pesanans as $index => $pesanan)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-4 px-5 text-slate-400 font-semibold">{{ $index + 1 }}</td>
                                    <td class="py-4 px-5 font-mono font-bold text-blue-600">{{ $pesanan->kode_invoice }}</td>
                                    <td class="py-4 px-5 text-xs text-slate-500">{{ \Carbon\Carbon::parse($pesanan->tanggal_masuk)->format('d F Y') }}</td>
                                    <td class="py-4 px-5 font-bold text-slate-800">{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</td>
                                    <td class="py-4 px-5 text-slate-600">{{ $pesanan->laundry->nama_layanan ?? '-' }}</td>
                                    <td class="py-4 px-5 font-semibold text-slate-700">{{ (float)$pesanan->berat_atau_jumlah }} {{ $pesanan->laundry && $pesanan->laundry->jenis_paket == 'Kiloan' ? 'Kg' : 'Item' }}</td>
                                    <td class="py-4 px-5">
                                        @if($pesanan->status_pembayaran == 'Lunas')
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-black bg-emerald-100 text-emerald-800">LUNAS</span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-black bg-rose-100 text-rose-800">BELUM</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-right font-black text-slate-900">
                                        Rp{{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12 text-center text-slate-400">
                                        Belum ada riwayat transaksi tercatat.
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
