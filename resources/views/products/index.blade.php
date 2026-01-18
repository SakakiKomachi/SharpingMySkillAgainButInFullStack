<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">

                <a href="{{ route('products.create') }}"
                   class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded">
                    Tambah Barang
                </a>

                <table class="w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border p-2">Nama</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Stok</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td class="border p-2">{{ $product->name }}</td>
                                <td class="border p-2">Rp {{ number_format($product->price) }}</td>
                                <td class="border p-2">{{ $product->stock }}</td>
                                <td class="border p-2">
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="text-blue-600">Edit</a>

                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600"
                                                onclick="return confirm('Hapus barang?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
