<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-slate-900 tracking-tight flex items-center gap-2">
                    Layanan & Paket Laundry
                </h2>
                <p class="text-xs text-slate-500 mt-1">Daftar paket cuci yang dapat dipesan oleh pelanggan.</p>
            </div>
            <a href="{{ route('admin.laundries.create') }}"
                class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition-all hover:scale-[1.02]">
                <i class="fa-solid fa-plus"></i>
                Tambah Paket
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
                                <th class="py-4 px-6">No</th>
                                <th class="py-4 px-6">Nama Layanan</th>
                                <th class="py-4 px-6">Kategori / Jenis</th>
                                <th class="py-4 px-6">Tarif Harga</th>
                                <th class="py-4 px-6">Waktu Pengerjaan</th>
                                <th class="py-4 px-6">Deskripsi</th>
                                <th class="py-4 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($laundries as $index => $item)
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="py-4 px-6 text-slate-400 font-semibold">{{ $index + 1 }}</td>
                                    <td class="py-4 px-6 font-bold text-slate-900">
                                        {{ $item->nama_layanan }}
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                            {{ $item->jenis_paket }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 font-extrabold text-blue-600">
                                        Rp{{ number_format($item->harga, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-slate-400">/{{ $item->jenis_paket == 'Kiloan' ? 'kg' : 'item' }}</span>
                                    </td>
                                    <td class="py-4 px-6 text-slate-600 font-medium">
                                        <i class="fa-regular fa-clock text-slate-400 mr-1 text-xs"></i>
                                        {{ $item->estimasi }}
                                    </td>
                                    <td class="py-4 px-6 text-slate-500 max-w-xs truncate text-xs">
                                        {{ $item->deskripsi ?? '-' }}
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="{{ route('admin.laundries.edit', $item->id) }}"
                                                class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 flex items-center justify-center transition">
                                                <i class="fa-solid fa-pen text-xs"></i>
                                            </a>
                                            <form action="{{ route('admin.laundries.destroy', $item->id) }}" method="POST" class="inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">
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
                                    <td colspan="7" class="py-12 text-center text-slate-400">
                                        <i class="fa-solid fa-inbox text-4xl mb-3 block text-slate-300"></i>
                                        Belum ada data paket layanan laundry.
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
