<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Keranjang Belanja Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                {{-- Cek apakah ada barang di keranjang --}}
                @if($cartItems && $cartItems->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b bg-gray-50">
                                    <th class="py-4 px-2">Produk</th>
                                    <th class="py-4 px-2">Harga</th>
                                    <th class="py-4 px-2 text-center">Jumlah</th>
                                    <th class="py-4 px-2">Subtotal</th>
                                    <th class="py-4 px-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-4 px-2 font-semibold">{{ $item->product->nama_jaket }}</td>
                                    <td class="py-4 px-2">Rp {{ number_format($item->product->harga, 0, ',', '.') }}</td>
                                    <td class="py-4 px-2 text-center">{{ $item->quantity }}</td>
                                    <td class="py-4 px-2 font-bold text-blue-600">
                                        Rp {{ number_format($item->product->harga * $item->quantity, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-2">
                                        {{-- Pastikan route cart.destroy sudah ada di web.php --}}
                                        <form action="{{ route('cart.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700 underline text-sm" onclick="return confirm('Hapus item ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 flex flex-col items-end">
                        <div class="text-xl mb-4">
                            Total Pembayaran: <span class="font-bold text-2xl text-green-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex gap-4">
                            <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-bold hover:bg-gray-300 transition">
                                Kembali Belanja
                            </a>
                            <form action="{{ route('checkout') }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin melakukan pembayaran?')" class="bg-green-600 text-white px-10 py-3 rounded-lg font-bold hover:bg-green-700 shadow-lg transition">
                                    Bayar Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="text-center py-12">
                        <p class="text-gray-500 text-lg mb-6">Keranjang kamu masih kosong nih...</p>
                        <a href="{{ route('dashboard') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition">
                            Lihat Katalog Jaket
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
