<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Data Pelanggan') }}
            </h2>
            <a href="{{ route('admin.pelanggans.create') }}"
                class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-4 py-2 rounded-md shadow transition">
                + Tambah Pelanggan Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                @if (session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-md text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-green-600 text-white">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">No</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Nama Pelanggan</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Nomor HP/WA</th>
                                <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Alamat</th>
                                <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 text-sm">
                            @forelse ($pelanggans as $index => $pelanggan)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-600">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900">{{ $pelanggan->nama_pelanggan }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-700">{{ $pelanggan->no_hp }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $pelanggan->alamat ?? '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                                        <a href="{{ route('admin.pelanggans.edit', $pelanggan->id) }}"
                                            class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white text-xs font-semibold px-3 py-1.5 rounded transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.pelanggans.destroy', $pelanggan->id) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-block bg-red-500 hover:bg-red-600 text-white text-xs font-semibold px-3 py-1.5 rounded transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                                        Belum ada data pelanggan. Silakan klik tombol <b>+ Tambah Pelanggan Baru</b>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    <a href="{{ route('admin.dashboard') }}" class="text-green-600 hover:underline text-sm font-medium">
                        &larr; Kembali ke Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
