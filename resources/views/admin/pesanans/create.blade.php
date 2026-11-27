<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Pesanan Laundry Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                <form action="{{ route('admin.pesanans.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <!-- Pelanggan -->
                        <div>
                            <label for="pelanggan_id" class="block text-sm font-bold text-gray-700 mb-2">
                                Pilih Pelanggan
                            </label>
                            <select
                                name="pelanggan_id"
                                id="pelanggan_id"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                required
                            >
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($pelanggans as $p)
                                    <option value="{{ $p->id }}" {{ old('pelanggan_id') == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_pelanggan }} ({{ $p->no_hp }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Belum ada pelanggan? <a href="{{ route('admin.pelanggans.create') }}" class="text-purple-600 underline">Tambah di sini</a></p>
                            @error('pelanggan_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Paket Laundry -->
                        <div>
                            <label for="laundry_id" class="block text-sm font-bold text-gray-700 mb-2">
                                Pilih Layanan / Paket Laundry
                            </label>
                            <select
                                name="laundry_id"
                                id="laundry_id"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                required
                            >
                                <option value="">-- Pilih Layanan --</option>
                                @foreach($laundries as $l)
                                    <option value="{{ $l->id }}" data-harga="{{ $l->harga }}" {{ old('laundry_id') == $l->id ? 'selected' : '' }}>
                                        {{ $l->nama_layanan }} (Rp{{ number_format($l->harga, 0, ',', '.') }} / {{ $l->jenis_paket }})
                                    </option>
                                @endforeach
                            </select>
                            @error('laundry_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-4">
                        <!-- Berat / Jumlah -->
                        <div>
                            <label for="berat_atau_jumlah" class="block text-sm font-bold text-gray-700 mb-2">
                                Berat (Kg) / Jumlah (Pcs)
                            </label>
                            <input
                                type="number"
                                step="0.1"
                                min="0.1"
                                name="berat_atau_jumlah"
                                id="berat_atau_jumlah"
                                value="{{ old('berat_atau_jumlah', 1) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                required
                            >
                            @error('berat_atau_jumlah')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Pesanan -->
                        <div>
                            <label for="status_pesanan" class="block text-sm font-bold text-gray-700 mb-2">
                                Status Pesanan
                            </label>
                            <select
                                name="status_pesanan"
                                id="status_pesanan"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                required
                            >
                                <option value="Baru" {{ old('status_pesanan') == 'Baru' ? 'selected' : '' }}>Baru</option>
                                <option value="Proses" {{ old('status_pesanan') == 'Proses' ? 'selected' : '' }}>Proses Cuci</option>
                                <option value="Selesai" {{ old('status_pesanan') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="Diambil" {{ old('status_pesanan') == 'Diambil' ? 'selected' : '' }}>Diambil</option>
                            </select>
                            @error('status_pesanan')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status Pembayaran -->
                        <div>
                            <label for="status_pembayaran" class="block text-sm font-bold text-gray-700 mb-2">
                                Status Pembayaran
                            </label>
                            <select
                                name="status_pembayaran"
                                id="status_pembayaran"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                required
                            >
                                <option value="Belum Lunas" {{ old('status_pembayaran') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                                <option value="Lunas" {{ old('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                            </select>
                            @error('status_pembayaran')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                        <!-- Tanggal Masuk -->
                        <div>
                            <label for="tanggal_masuk" class="block text-sm font-bold text-gray-700 mb-2">
                                Tanggal Masuk
                            </label>
                            <input
                                type="date"
                                name="tanggal_masuk"
                                id="tanggal_masuk"
                                value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                required
                            >
                            @error('tanggal_masuk')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal Selesai -->
                        <div>
                            <label for="tanggal_selesai" class="block text-sm font-bold text-gray-700 mb-2">
                                Estimasi / Tanggal Selesai
                            </label>
                            <input
                                type="date"
                                name="tanggal_selesai"
                                id="tanggal_selesai"
                                value="{{ old('tanggal_selesai') }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                            >
                            @error('tanggal_selesai')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="mb-6">
                        <label for="catatan" class="block text-sm font-bold text-gray-700 mb-2">
                            Catatan Khusus (Opsional)
                        </label>
                        <textarea
                            name="catatan"
                            id="catatan"
                            rows="2"
                            placeholder="Misal: Jangan gunakan pemutih, pisahkan pakaian putih, dll"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-purple-500 focus:ring-purple-500"
                        >{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.pesanans.index') }}"
                            class="bg-gray-500 text-white text-sm font-medium px-4 py-2 rounded-md hover:bg-gray-600 transition">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-purple-600 text-white text-sm font-semibold px-5 py-2 rounded-md hover:bg-purple-700 transition">
                            Simpan & Buat Pesanan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
