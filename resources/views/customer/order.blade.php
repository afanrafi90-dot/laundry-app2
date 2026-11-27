<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Form Pemesanan Laundry Online') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 border border-gray-100">

                <div class="mb-6 border-b pb-4">
                    <h3 class="text-lg font-bold text-gray-800">🧺 Pesan Antar-Jemput / Drop-off Laundry</h3>
                    <p class="text-sm text-gray-600">Isi detail cucian Anda di bawah ini, tim laundry kami akan segera memprosesnya.</p>
                </div>

                <form action="{{ route('customer.order.store') }}" method="POST">
                    @csrf

                    <!-- Nama Customer -->
                    <div class="mb-4">
                        <label for="nama_pelanggan" class="block text-sm font-bold text-gray-700 mb-2">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            name="nama_pelanggan"
                            id="nama_pelanggan"
                            value="{{ old('nama_pelanggan', $user->name) }}"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            required
                        >
                        @error('nama_pelanggan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- No WhatsApp / HP -->
                    <div class="mb-4">
                        <label for="no_hp" class="block text-sm font-bold text-gray-700 mb-2">
                            Nomor WhatsApp / HP Aktif
                        </label>
                        <input
                            type="text"
                            name="no_hp"
                            id="no_hp"
                            value="{{ old('no_hp', $pelanggan->no_hp ?? '') }}"
                            placeholder="Contoh: 081234567890"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            required
                        >
                        @error('no_hp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alamat Penjemputan / Pengantaran -->
                    <div class="mb-4">
                        <label for="alamat" class="block text-sm font-bold text-gray-700 mb-2">
                            Alamat Lengkap (Untuk Antar-Jemput Cucian)
                        </label>
                        <textarea
                            name="alamat"
                            id="alamat"
                            rows="2"
                            placeholder="Nama jalan, nomor rumah, RT/RW, atau patokan lokasi..."
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >{{ old('alamat', $pelanggan->alamat ?? '') }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <!-- Paket Laundry -->
                        <div>
                            <label for="laundry_id" class="block text-sm font-bold text-gray-700 mb-2">
                                Paket Layanan Laundry
                            </label>
                            <select
                                name="laundry_id"
                                id="laundry_id"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required
                            >
                                <option value="">-- Pilih Paket Layanan --</option>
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

                        <!-- Estimasi Berat / Jumlah -->
                        <div>
                            <label for="estimasi_berat" class="block text-sm font-bold text-gray-700 mb-2">
                                Perkiraan Berat (Kg) / Jumlah Item
                            </label>
                            <input
                                type="number"
                                step="0.5"
                                min="0.5"
                                name="estimasi_berat"
                                id="estimasi_berat"
                                value="{{ old('estimasi_berat', 2) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                required
                            >
                            <p class="text-xs text-gray-500 mt-1">Berat pasti akan ditimbang kembali saat cucian diterima tim kasir.</p>
                            @error('estimasi_berat')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Catatan Khusus -->
                    <div class="mb-6">
                        <label for="catatan" class="block text-sm font-bold text-gray-700 mb-2">
                            Catatan Khusus (Opsional)
                        </label>
                        <textarea
                            name="catatan"
                            id="catatan"
                            rows="2"
                            placeholder="Misal: Jangan dicampur dengan pakaian luntur, gunakan pelembut ekstra, dll."
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >{{ old('catatan') }}</textarea>
                    </div>

                    <div class="flex items-center justify-between pt-4 border-t">
                        <a href="{{ route('customer.dashboard') }}"
                            class="bg-gray-500 text-white text-sm font-semibold px-4 py-2 rounded-md hover:bg-gray-600 transition">
                            &larr; Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-600 text-white text-sm font-bold px-6 py-2.5 rounded-md hover:bg-blue-700 shadow transition">
                            Kirim Pesanan Laundry
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
