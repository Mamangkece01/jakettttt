<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Kendali Admin') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div class="bg-white overflow-hidden shadow-xl rounded-3xl border border-gray-100 p-8 transform transition hover:scale-105 duration-300 flex flex-col justify-between">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-blue-100 text-blue-600 rounded-full mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 11m8 4V5" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-gray-800 mb-2 uppercase tracking-wider">Produk</h3>
                        <p class="text-sm text-gray-500 mb-6">Kelola stok dan inventaris jaket dengan mudah.</p>
                    </div>
                    <a href="{{ route('produk.index') }}" class="group inline-flex items-center justify-center px-6 py-3 font-bold text-white bg-blue-600 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-100 transition-all duration-200">
                        <span class="uppercase tracking-wide text-sm">Kelola Produk</span>
                        <svg class="w-4 h-4 ml-2 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-xl rounded-3xl border border-gray-100 p-8 transform transition hover:scale-105 duration-300 flex flex-col justify-between">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-green-100 text-green-600 rounded-full mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-gray-800 mb-2 uppercase tracking-wider">Pengguna</h3>
                        <p class="text-sm text-gray-500 mb-6">Lihat dan manajemen daftar member terdaftar.</p>
                    </div>
                    <a href="{{ route('admin.users') }}" class="group inline-flex items-center justify-center px-6 py-3 font-bold text-white bg-green-600 rounded-xl hover:bg-green-700 shadow-lg shadow-green-100 transition-all duration-200">
                        <span class="uppercase tracking-wide text-sm">Lihat Member</span>
                        <svg class="w-4 h-4 ml-2 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-xl rounded-3xl border border-gray-100 p-8 transform transition hover:scale-105 duration-300 flex flex-col justify-between">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-purple-100 text-purple-600 rounded-full mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-extrabold text-gray-800 mb-2 uppercase tracking-wider">Laporan</h3>
                        <p class="text-sm text-gray-500 mb-6">Pantau total pendapatan dan hasil penjualan.</p>
                    </div>
                    <a href="{{ route('admin.laporan') }}" class="group inline-flex items-center justify-center px-6 py-3 font-bold text-white bg-purple-600 rounded-xl hover:bg-purple-700 shadow-lg shadow-purple-100 transition-all duration-200">
                        <span class="uppercase tracking-wide text-sm">Buka Laporan</span>
                        <svg class="w-4 h-4 ml-2 transition-transform duration-200 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
