<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-3xl font-black text-gray-900 uppercase tracking-tight">Koleksi Jaket</h2>
                <p class="text-gray-500">Temukan gaya terbaikmu hari ini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">

                @foreach($products as $product)
                    <div class="p-6 bg-white rounded-3xl shadow-lg border border-gray-100 flex flex-col h-full hover:shadow-2xl transition duration-300">

                        <div class="w-32 h-40 mb-4 overflow-hidden rounded-2xl bg-gray-100 flex items-center justify-center border-4 border-white shadow-sm self-center shrink-0">
                            @if($product->image)
                                <img src="{{ asset('images/' . $product->image) }}"
                                     alt="{{ $product->nama_jaket }}"
                                     class="h-full w-full object-cover"
                                     onerror="this.onerror=null;this.src='https://via.placeholder.com/150?text=Foto+Tidak+Ditemukan';">
                            @else
                                <div class="text-gray-400 text-[10px] italic text-center p-2">
                                    Gambar tidak tersedia
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-col flex-grow text-center">
                            <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-1 uppercase">
                                {{ $product->nama_jaket }}
                            </h3>
                            <p class="text-xs text-gray-500 mb-4 line-clamp-2">
                                {{ $product->deskripsi }}
                            </p>
                        </div>

                        <div class="mt-auto">
                            <div class="flex items-center justify-between pt-3 border-t border-gray-50">
                                <div class="flex flex-col">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase">Harga</span>
                                    <span class="text-lg font-black text-blue-600">
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase block">Stok</span>
                                    <span class="text-xs font-bold text-gray-600 bg-gray-100 px-2 py-0.5 rounded-lg">
                                        {{ $product->stok }} Pcs
                                    </span>
                                </div>
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('produk.show', $product->id) }}"
                                   class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-2xl text-sm transition duration-200 shadow-md shadow-blue-100">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach

            </div>
        </div>
    </div>
</x-app-layout>
