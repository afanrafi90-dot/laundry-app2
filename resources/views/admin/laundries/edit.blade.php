<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Paket Laundry') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                <form action="{{ route('admin.laundries.update', $laundry->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama Layanan -->
                    <div class="mb-4">
                        <label for="nama_layanan" class="block text-sm font-bold text-gray-700 mb-2">
                            Nama Layanan / Paket
                        </label>
                        <input
                            type="text"
                            name="nama_layanan"
                            id="nama_layanan"
                            value="{{ old('nama_layanan', $laundry->nama_layanan) }}"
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
                                <option value="Kiloan" {{ old('jenis_paket', $laundry->jenis_paket) == 'Kiloan' ? 'selected' : '' }}>Kiloan</option>
                                <option value="Satuan" {{ old('jenis_paket', $laundry->jenis_paket) == 'Satuan' ? 'selected' : '' }}>Satuan</option>
                                <option value="Express" {{ old('jenis_paket', $laundry->jenis_paket) == 'Express' ? 'selected' : '' }}>Express (Kilat)</option>
                                <option value="Bed Cover" {{ old('jenis_paket', $laundry->jenis_paket) == 'Bed Cover' ? 'selected' : '' }}>Bed Cover / Karpet</option>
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
                                value="{{ old('harga', $laundry->harga) }}"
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
                            value="{{ old('estimasi', $laundry->estimasi) }}"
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
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >{{ old('deskripsi', $laundry->deskripsi) }}</textarea>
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
                            Perbarui Paket
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
