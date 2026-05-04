<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Electronics
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('status'))
                    <div class="mb-4 text-green-600 font-semibold">{{ session('status') }}</div>
                @endif

                @can('create electronics')
                <a href="{{ route('electronics.create') }}"
                   class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">
                    + Tambah Barang
                </a>
                @endcan

                <table class="w-full border-collapse border border-gray-300 mt-4">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">No</th>
                            <th class="border p-2">Nama Barang</th>
                            <th class="border p-2">Brand</th>
                            <th class="border p-2">Stok</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($electronics as $i => $item)
                        <tr>
                            <td class="border p-2 text-center">{{ $i + 1 }}</td>
                            <td class="border p-2">{{ $item->nama_barang }}</td>
                            <td class="border p-2">{{ $item->brand }}</td>
                            <td class="border p-2 text-center">{{ $item->stok }}</td>
                            <td class="border p-2">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="border p-2 text-center">
                                @can('edit electronics')
                                <a href="{{ route('electronics.edit', $item->id) }}"
                                   class="text-blue-600 mr-2">Edit</a>
                                @endcan

                                @can('delete electronics')
                                <form action="{{ route('electronics.destroy', $item->id) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600"
                                        onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>