<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Produk: {{ $product->nama_jaket }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-gray-200 h-96 rounded-lg flex items-center justify-center">
                        <span class="text-gray-500 text-lg">Foto {{ $product->nama_jaket }}</span>
                    </div>

                    <div>
                        <h3 class="text-3xl font-bold mb-2">{{ $product->nama_jaket }}</h3>
                        <p class="text-2xl text-blue-600 font-bold mb-4">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>

                        <div class="mb-6">
                            <h4 class="font-bold text-gray-700">Deskripsi:</h4>
                            <p class="text-gray-600 leading-relaxed">{{ $product->deskripsi }}</p>
                        </div>

                        <p class="text-sm text-gray-500 mb-6">Stok Tersedia: <span class="font-bold text-black">{{ $product->stok }}</span></p>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
    @csrf
    <div class="flex items-center gap-4">
        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stok }}" class="w-20 border-gray-300 rounded">
        <button type="submit" class="bg-black text-white px-8 py-3 rounded-lg font-bold hover:bg-gray-800 transition">
            + Tambah ke Keranjang
        </button>
    </div>
</form>

                        <a href="{{ route('dashboard') }}" class="mt-6 inline-block text-gray-500 underline">Kembali ke Katalog</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
