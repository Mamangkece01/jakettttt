<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Produk Jaket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Daftar Jaket</h3>
                    <a href="{{ route('produk.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-200 text-sm">
                        + Tambah Jaket
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-100">
                        <thead>
                            <tr class="bg-gray-50 text-gray-700 uppercase text-xs tracking-wider">
                                <th class="border p-3 text-center">Foto</th>
                                <th class="border p-3 text-left">Nama Jaket</th>
                                <th class="border p-3 text-left">Harga</th>
                                <th class="border p-3 text-center">Stok Total</th>
                                <th class="border p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600">
    @forelse($products as $p)
    <tr class="hover:bg-gray-50 transition border-b">
        <td class="px-6 py-4 whitespace-nowrap text-center">
            @if($p->image)
                <img src="{{ asset('images/' . $p->image) }}"
                     alt="Foto"
                     class="w-16 h-16 object-cover rounded-lg border mx-auto shadow-sm"
                     onerror="this.src='https://via.placeholder.com/150?text=Error+Path';">
            @else
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center mx-auto border border-dashed">
                    <span class="text-gray-400 italic text-[10px]">No Photo</span>
                </div>
            @endif
        </td>
        <td class="px-6 py-4 font-medium text-gray-900">{{ $p->nama_jaket }}</td>
        <td class="px-6 py-4 text-blue-600 font-bold">
            Rp {{ number_format($p->harga, 0, ',', '.') }}
        </td>
        <td class="px-6 py-4 text-center">
            <span class="bg-gray-100 px-3 py-1 rounded-full text-xs font-bold text-gray-600">
                {{ $p->stok }} Pcs
            </span>
        </td>
        <td class="px-6 py-4 text-center">
            <div class="flex justify-center gap-2">
                <a href="{{ route('produk.edit', $p->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-xl text-xs font-bold transition">
                    EDIT
                </a>
                <form action="{{ route('produk.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-xs font-bold transition">
                        HAPUS
                    </button>
                </form>
            </div>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" class="p-10 text-center text-gray-400 italic">Data masih kosong.</td>
    </tr>
    @endforelse
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
