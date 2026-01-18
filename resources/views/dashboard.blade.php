<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Kasir') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- HEADER --}}
                    <p class="mb-4 text-lg">Halo, Kasir 👋</p>

                    {{-- LINK KE CRUD BARANG --}}
                    <a href="{{ route('products.index') }}"
                       class="inline-block mb-6 bg-gray-800 text-white px-4 py-2 rounded">
                        Kelola Barang
                    </a>

                    {{-- FORM KASIR --}}
                    <form method="POST" action="{{ route('transactions.store') }}">
                        @csrf

                        <table class="w-full border-collapse border">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border p-2 text-left">Barang</th>
                                    <th class="border p-2 text-left">Harga</th>
                                    <th class="border p-2 text-left">Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="border p-2">
                                            {{ $product->name }}
                                        </td>
                                        <td class="border p-2">
                                            Rp {{ number_format($product->price) }}
                                        </td>
                                        <td class="border p-2">
                                            <input type="number"
                                                   name="items[{{ $product->id }}][qty]"
                                                   value="0"
                                                   min="0"
                                                   class="w-20 border rounded px-2"
                                                   oninput="calculateTotal()">

                                            <input type="hidden"
                                                   name="items[{{ $product->id }}][product_id]"
                                                   value="{{ $product->id }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- TOTAL --}}
                        <div class="mt-4 text-lg">
                            <strong>Total: Rp <span id="total">0</span></strong>
                        </div>

                        {{-- BUTTON BAYAR --}}
                        <button type="submit"
                                class="mt-4 bg-blue-600 text-white px-6 py-2 rounded">
                            Bayar & Print
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT AUTO TOTAL --}}
    <script>
        function calculateTotal() {
            let total = 0;

            @foreach ($products as $product)
                const qty{{ $product->id }} =
                    document.querySelector(
                        'input[name="items[{{ $product->id }}][qty]"]'
                    ).value;

                total += qty{{ $product->id }} * {{ $product->price }};
            @endforeach

            document.getElementById('total').innerText =
                total.toLocaleString('id-ID');
        }
    </script>
</x-app-layout>
