<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->nama_jaket }} | Detail</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        input[type="radio"]:checked + label {
            background-color: #1e293b !important;
            color: white !important;
            border-color: #1e293b !important;
        }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-6">
    <div class="max-w-2xl w-full bg-white rounded-[3rem] shadow-2xl p-10 md:p-16 border border-slate-100">
        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-blue-600 font-bold mb-10 inline-block">
            ← Kembali
        </a>

        <div class="text-center">
            <h1 class="text-5xl font-black text-slate-900 mb-4 uppercase tracking-tighter">{{ $product->nama_jaket }}</h1>
            <p class="text-3xl font-bold text-blue-600 mb-8">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>

            <div class="mb-10">
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Deskripsi</h3>
                <p class="text-slate-600 italic">"{{ $product->deskripsi }}"</p>
            </div>

            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="space-y-10">
                @csrf
                <div class="max-w-sm mx-auto">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6 text-center">Pilih Ukuran</h3>
                    <div class="grid grid-cols-4 gap-4">
                        @foreach(['s', 'm', 'l', 'xl'] as $size)
                            @php $stok = $product->{'stok_'.$size}; @endphp
                            <div class="relative">
                                <input type="radio" name="size" id="size_{{ $size }}" value="{{ strtoupper($size) }}" class="hidden peer" {{ $stok <= 0 ? 'disabled' : '' }} required>
                                <label for="size_{{ $size }}" class="flex flex-col items-center justify-center py-4 rounded-2xl border-2 border-slate-50 bg-slate-50 cursor-pointer hover:bg-slate-100 peer-disabled:opacity-20 peer-disabled:cursor-not-allowed transition-all">
                                    <span class="text-[10px] font-bold opacity-50 mb-1">{{ strtoupper($size) }}</span>
                                    <span class="font-black text-slate-800">{{ $stok }}</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white py-6 rounded-3xl font-black uppercase tracking-widest shadow-2xl transition-all active:scale-95">
                    TAMBAH KE KERANJANG
                </button>
            </form>
        </div>
    </div>
</body>
</html>
