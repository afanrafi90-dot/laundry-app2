<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pelanggan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                <form action="{{ route('admin.pelanggans.store') }}" method="POST">
                    @csrf

                    <!-- Nama Pelanggan -->
                    <div class="mb-4">
                        <label for="nama_pelanggan" class="block text-sm font-bold text-gray-700 mb-2">
                            Nama Pelanggan
                        </label>
                        <input
                            type="text"
                            name="nama_pelanggan"
                            id="nama_pelanggan"
                            value="{{ old('nama_pelanggan') }}"
                            placeholder="Contoh: Budi Santoso"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"
                            required
                        >
                        @error('nama_pelanggan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor HP / WhatsApp -->
                    <div class="mb-4">
                        <label for="no_hp" class="block text-sm font-bold text-gray-700 mb-2">
                            Nomor HP / WhatsApp
                        </label>
                        <input
                            type="text"
                            name="no_hp"
                            id="no_hp"
                            value="{{ old('no_hp') }}"
                            placeholder="Contoh: 081234567890"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"
                            required
                        >
                        @error('no_hp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat -->
                    <div class="mb-6">
                        <label for="alamat" class="block text-sm font-bold text-gray-700 mb-2">
                            Alamat Lengkap
                        </label>
                        <textarea
                            name="alamat"
                            id="alamat"
                            rows="3"
                            placeholder="Contoh: Jl. Merdeka No. 12, RT 02/04"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"
                        >{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.pelanggans.index') }}"
                            class="bg-gray-500 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-gray-600 transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-green-600 text-white text-sm font-semibold px-5 py-2 rounded-md hover:bg-green-700 transition">
                            Simpan Data Pelanggan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
