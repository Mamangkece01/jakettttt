<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Penjualan Jaket') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm rounded-2xl mb-6 border border-gray-100">
                <div class="p-8 flex items-center justify-between bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
                    <div>
                        <p class="text-blue-100 text-sm font-medium uppercase tracking-wider">Total Pendapatan Keseluruhan</p>
                        <h3 class="text-4xl font-extrabold mt-1">
                            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="bg-white/20 p-4 rounded-2xl backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800">Riwayat Transaksi</h3>
                    <span class="text-sm text-gray-500 italic">Data otomatis diperbarui setiap ada checkout</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase text-xs font-bold tracking-widest">
                                <th class="px-6 py-4 border-b">Pembeli</th>
                                <th class="px-6 py-4 border-b">Produk</th>
                                <th class="px-6 py-4 border-b text-center">Ukuran</th>
                                <th class="px-6 py-4 border-b text-center">Jumlah</th>
                                <th class="px-6 py-4 border-b text-right">Subtotal</th>
                                <th class="px-6 py-4 border-b text-center">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($sales as $item)
                            <tr class="hover:bg-blue-50/30 transition-colors duration-200">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold mr-3 text-xs">
                                            {{ strtoupper(substr($item->user->name, 0, 1)) }}
                                        </div>
                                        {{ $item->user->name }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $item->nama_produk }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-bold text-gray-800">{{ $item->ukuran }}</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">
                                        {{ $item->jumlah }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-blue-600">
                                    Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center text-sm text-gray-500">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                    Belum ada transaksi masuk.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
