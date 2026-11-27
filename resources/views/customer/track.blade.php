<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lacak Status Cucian Laundry - LaundryApp</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased flex flex-col justify-between">
    <!-- Header -->
    <header class="bg-white border-b border-slate-200 py-4 px-6 shadow-sm">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-md shadow-blue-500/20">
                    <i class="fa-solid fa-soap text-sm"></i>
                </div>
                <span class="font-extrabold text-lg tracking-tight text-slate-900">Laundry<span class="text-blue-600">App</span></span>
            </a>
            <a href="{{ url('/') }}" class="text-xs font-bold text-slate-500 hover:text-blue-600 transition flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Beranda
            </a>
        </div>
    </header>

    <main class="py-12 px-4 max-w-3xl mx-auto w-full">
        <div class="text-center mb-8">
            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200 uppercase tracking-widest mb-3">
                <i class="fa-solid fa-bolt text-amber-500"></i> Real-time Tracking
            </span>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Cek Status Cucian Laundry</h1>
            <p class="text-slate-500 text-sm mt-1">Ketikkan nomor invoice untuk memantau progress pengerjaan pakaian Anda.</p>
        </div>

        <!-- Form Pencarian Invoice -->
        <div class="bg-white p-3 rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/50 mb-8">
            <form action="{{ route('customer.track') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                <div class="relative flex-1">
                    <i class="fa-solid fa-receipt absolute left-4 top-3.5 text-slate-400"></i>
                    <input
                        type="text"
                        name="invoice"
                        value="{{ $invoice }}"
                        placeholder="Masukkan nomor invoice (contoh: INV-20261127-0001)"
                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl font-mono text-sm uppercase font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
                        required
                    >
                </div>
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs uppercase tracking-wider px-6 py-3 rounded-xl shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02] flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i> Lacak Sekarang
                </button>
            </form>
        </div>

        @if($invoice && !$pesanan)
            <div class="bg-rose-50 border border-rose-200 text-rose-800 p-6 rounded-2xl text-center shadow-sm">
                <i class="fa-solid fa-circle-xmark text-rose-500 text-3xl mb-2 block"></i>
                <h4 class="font-bold text-base">Invoice Tidak Ditemukan</h4>
                <p class="text-xs text-rose-600 mt-1">Nomor invoice <b>{{ $invoice }}</b> tidak terdaftar dalam sistem kami. Silakan pastikan nomor yang dimasukkan sudah sesuai dengan nota.</p>
            </div>
        @endif

        @if($pesanan)
            <!-- Kartu Kwitansi & Progres Cucian -->
            <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
                <!-- Header Kwitansi -->
                <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-6 sm:p-8 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest block">No. Invoice Resmi</span>
                        <h3 class="text-2xl font-mono font-black tracking-tight text-white mt-0.5">{{ $pesanan->kode_invoice }}</h3>
                        <p class="text-xs text-slate-400 mt-1">
                            <i class="fa-regular fa-calendar mr-1"></i> Masuk: {{ \Carbon\Carbon::parse($pesanan->tanggal_masuk)->format('d F Y') }}
                        </p>
                    </div>
                    <div class="text-left sm:text-right">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-widest block mb-1">Status Pengerjaan</span>
                        @if($pesanan->status_pesanan == 'Baru')
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-blue-500 text-white">
                                <span class="w-2 h-2 rounded-full bg-white"></span> Baru Diterima
                            </span>
                        @elseif($pesanan->status_pesanan == 'Proses')
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-amber-500 text-white animate-pulse">
                                <i class="fa-solid fa-spinner fa-spin text-xs"></i> Sedang Dicuci & Setrika
                            </span>
                        @elseif($pesanan->status_pesanan == 'Selesai')
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-emerald-500 text-white">
                                <i class="fa-solid fa-check text-xs"></i> Selesai (Siap Ambil)
                            </span>
                        @elseif($pesanan->status_pesanan == 'Diambil')
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-slate-600 text-white">
                                <i class="fa-solid fa-box-open text-xs"></i> Sudah Diambil
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Visual Stepper Progress Bar Modern -->
                <div class="p-6 sm:p-8 border-b border-slate-100 bg-slate-50/50">
                    <div class="grid grid-cols-4 gap-2 relative">
                        <!-- Step 1: Diterima -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-sm font-bold shadow-sm transition-all {{ in_array($pesanan->status_pesanan, ['Baru', 'Proses', 'Selesai', 'Diambil']) ? 'bg-blue-600 text-white' : 'bg-slate-200 text-slate-400' }}">
                                <i class="fa-solid fa-box"></i>
                            </div>
                            <span class="text-xs font-extrabold text-slate-800 mt-2">Diterima</span>
                            <span class="text-[10px] text-slate-400">Antrian Cuci</span>
                        </div>

                        <!-- Step 2: Proses -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-sm font-bold shadow-sm transition-all {{ in_array($pesanan->status_pesanan, ['Proses', 'Selesai', 'Diambil']) ? 'bg-blue-600 text-white ring-4 ring-blue-100' : 'bg-slate-200 text-slate-400' }}">
                                <i class="fa-solid fa-soap"></i>
                            </div>
                            <span class="text-xs font-extrabold text-slate-800 mt-2">Pencucian</span>
                            <span class="text-[10px] text-slate-400">Cuci & Setrika</span>
                        </div>

                        <!-- Step 3: Selesai -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-sm font-bold shadow-sm transition-all {{ in_array($pesanan->status_pesanan, ['Selesai', 'Diambil']) ? 'bg-emerald-600 text-white ring-4 ring-emerald-100' : 'bg-slate-200 text-slate-400' }}">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <span class="text-xs font-extrabold text-slate-800 mt-2">Selesai</span>
                            <span class="text-[10px] text-slate-400">Siap Diambil</span>
                        </div>

                        <!-- Step 4: Diambil -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-2xl flex items-center justify-center text-sm font-bold shadow-sm transition-all {{ $pesanan->status_pesanan == 'Diambil' ? 'bg-slate-700 text-white' : 'bg-slate-200 text-slate-400' }}">
                                <i class="fa-solid fa-hand-holding-heart"></i>
                            </div>
                            <span class="text-xs font-extrabold text-slate-800 mt-2">Diambil</span>
                            <span class="text-[10px] text-slate-400">Transaksi Beres</span>
                        </div>
                    </div>
                </div>

                <!-- Detail Kwitansi -->
                <div class="p-6 sm:p-8 space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-xs font-semibold text-slate-500">Nama Pelanggan</span>
                        <span class="font-bold text-slate-800 text-sm">{{ $pesanan->pelanggan->nama_pelanggan ?? '-' }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-xs font-semibold text-slate-500">Paket Laundry</span>
                        <div class="text-right">
                            <span class="font-bold text-slate-800 text-sm">{{ $pesanan->laundry->nama_layanan ?? '-' }}</span>
                            <span class="text-xs text-slate-400 block">Rp{{ number_format($pesanan->laundry->harga ?? 0, 0, ',', '.') }} / {{ $pesanan->laundry->jenis_paket ?? '' }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-xs font-semibold text-slate-500">Berat / Kuantitas</span>
                        <span class="font-extrabold text-slate-800 text-sm">{{ (float)$pesanan->berat_atau_jumlah }} {{ $pesanan->laundry && $pesanan->laundry->jenis_paket == 'Kiloan' ? 'Kg' : 'Item' }}</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-slate-100">
                        <span class="text-xs font-semibold text-slate-500">Status Pembayaran</span>
                        <div>
                            @if($pesanan->status_pembayaran == 'Lunas')
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-check"></i> LUNAS
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-black bg-rose-100 text-rose-800">
                                    <i class="fa-solid fa-clock"></i> BELUM LUNAS
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-blue-50/70 p-4 rounded-2xl flex justify-between items-center mt-6">
                        <div>
                            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Total Tagihan</span>
                            <span class="text-2xl font-black text-blue-600">Rp{{ number_format($pesanan->total_bayar, 0, ',', '.') }}</span>
                        </div>
                        <button onclick="window.print()" class="text-xs font-bold text-blue-700 bg-white px-4 py-2 rounded-xl shadow-sm hover:bg-blue-50 transition border border-blue-200 flex items-center gap-1.5">
                            <i class="fa-solid fa-print"></i> Cetak Kwitansi
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </main>

    <footer class="py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} LaundryApp • Sistem Pelacakan Laundry Online
    </footer>
</body>
</html>
