<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Barang</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('electronics.update', $electronic->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Nama Barang</label>
                        <input type="text" name="nama_barang" value="{{ old('nama_barang', $electronic->nama_barang) }}"
                               class="w-full border rounded p-2" required>
                        @error('nama_barang') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Brand</label>
                        <input type="text" name="brand" value="{{ old('brand', $electronic->brand) }}"
                               class="w-full border rounded p-2" required>
                        @error('brand') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', $electronic->stok) }}"
                               class="w-full border rounded p-2" required min="0">
                        @error('stok') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-1">Harga</label>
                        <input type="number" name="harga" value="{{ old('harga', $electronic->harga) }}"
                               class="w-full border rounded p-2" required min="0">
                        @error('harga') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
                    <a href="{{ route('electronics.index') }}"
                       class="ml-2 text-gray-600">Batal</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>