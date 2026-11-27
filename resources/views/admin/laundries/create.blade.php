<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Paket Laundry Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                <form action="{{ route('admin.laundries.store') }}" method="POST">
                    @csrf

                    <!-- Nama Layanan -->
                    <div class="mb-4">
                        <label for="nama_layanan" class="block text-sm font-bold text-gray-700 mb-2">
                            Nama Layanan / Paket
                        </label>
                        <input
                            type="text"
                            name="nama_layanan"
                            id="nama_layanan"
                            value="{{ old('nama_layanan') }}"
                            placeholder="Contoh: Cuci Kering Setrika, Cuci Basah, Cuci Selimut"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            required
                        >
                        @error('nama_layanan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Jenis Paket -->
                        <div>
                            <label for="jenis_paket" class="block text-sm font-bold text-gray-700 mb-2">
                                Jenis Paket
                            </label>
                            <select
                                name="jenis_paket"
                                id="jenis_paket"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required
                            >
                                <option value="Kiloan" {{ old('jenis_paket') == 'Kiloan' ? 'selected' : '' }}>Kiloan</option>
                                <option value="Satuan" {{ old('jenis_paket') == 'Satuan' ? 'selected' : '' }}>Satuan</option>
                                <option value="Express" {{ old('jenis_paket') == 'Express' ? 'selected' : '' }}>Express (Kilat)</option>
                                <option value="Bed Cover" {{ old('jenis_paket') == 'Bed Cover' ? 'selected' : '' }}>Bed Cover / Karpet</option>
                            </select>
                            @error('jenis_paket')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div>
                            <label for="harga" class="block text-sm font-bold text-gray-700 mb-2">
                                Harga (Rp)
                            </label>
                            <input
                                type="number"
                                name="harga"
                                id="harga"
                                value="{{ old('harga') }}"
                                placeholder="Contoh: 7000"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required
                            >
                            @error('harga')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Estimasi -->
                    <div class="mb-4">
                        <label for="estimasi" class="block text-sm font-bold text-gray-700 mb-2">
                            Estimasi Waktu Pengerjaan
                        </label>
                        <input
                            type="text"
                            name="estimasi"
                            id="estimasi"
                            value="{{ old('estimasi', '2-3 Hari') }}"
                            placeholder="Contoh: 1 Hari, 2-3 Hari, 4 Jam"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            required
                        >
                        @error('estimasi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-6">
                        <label for="deskripsi" class="block text-sm font-bold text-gray-700 mb-2">
                            Keterangan / Deskripsi (Opsional)
                        </label>
                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            rows="3"
                            placeholder="Detail tentang apa yang termasuk di layanan ini..."
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.laundries.index') }}"
                            class="bg-gray-500 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-gray-600 transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-600 text-white text-sm font-semibold px-5 py-2 rounded-md hover:bg-blue-700 transition">
                            Simpan Paket Laundry
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
