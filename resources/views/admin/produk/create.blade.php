<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6 md:p-10">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
        <h1 class="text-2xl font-black text-gray-800 mb-8 uppercase tracking-tight">Tambah Jaket Baru</h1>

        @if ($errors->any())
            <div style="background: #fee2e2; border-left: 4px solid #ef4444; padding: 1rem; margin-bottom: 1.5rem; border-radius: 0.5rem;">
                <p style="color: #991b1b; font-weight: bold; margin-bottom: 0.5rem;">Terjadi Kesalahan:</p>
                <ul style="color: #b91c1c; font-size: 0.875rem; list-style: disc; margin-left: 1.25rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block font-bold text-gray-700 mb-2">Nama Jaket</label>
                    <input type="text" name="nama_jaket" value="{{ old('nama_jaket') }}"
                           class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Contoh: Varsity Jacket" required>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga') }}"
                           class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" placeholder="700000" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block font-bold text-gray-700 mb-2">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border border-gray-200 p-3 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none" rows="3" placeholder="Jelaskan detail bahan jaket..." required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="bg-blue-50 p-6 rounded-3xl border border-blue-100 mb-8">
                <h3 class="text-center text-blue-700 font-black uppercase tracking-widest text-sm mb-6">Input Stok Awal</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm text-center">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Size S</label>
                        <input type="number" name="stok_s" value="{{ old('stok_s', 0) }}" min="0" class="w-full text-center font-bold text-slate-700 outline-none" required>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm text-center">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Size M</label>
                        <input type="number" name="stok_m" value="{{ old('stok_m', 0) }}" min="0" class="w-full text-center font-bold text-slate-700 outline-none" required>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm text-center">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Size L</label>
                        <input type="number" name="stok_l" value="{{ old('stok_l', 0) }}" min="0" class="w-full text-center font-bold text-slate-700 outline-none" required>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-slate-100 shadow-sm text-center">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Size XL</label>
                        <input type="number" name="stok_xl" value="{{ old('stok_xl', 0) }}" min="0" class="w-full text-center font-bold text-slate-700 outline-none" required>
                    </div>
                </div>
            </div>

            <div class="mb-10">
                <label class="block text-sm font-bold text-slate-700 mb-4">Foto Produk</label>
                <div class="border-2 border-dashed border-slate-200 rounded-3xl p-8 text-center hover:border-blue-400 transition-colors relative">
                    <input type="file" name="image" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="flex flex-col items-center justify-center gap-2">
                        <span class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-bold text-sm shadow-lg shadow-blue-200">Choose File</span>
                        <span class="text-slate-400 text-xs font-medium">Format: JPG, PNG, JPEG (Maks. 2MB)</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-6 border-t border-slate-100">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-black px-10 py-4 rounded-2xl shadow-xl shadow-blue-200 transition-all active:scale-[0.97] cursor-pointer">
                    Simpan Produk Baru
                </button>
                <a href="{{ route('produk.index') }}" class="text-slate-400 font-bold hover:text-slate-600 px-6 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
</body>
</html>
