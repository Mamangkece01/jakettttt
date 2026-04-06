<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale; // Pastikan Model Sale sudah ada
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 1. Menampilkan Halaman Keranjang
    public function index()
    {
        $cart = session()->get('cart', []);

        // Mengubah array session menjadi collection agar sesuai dengan kebutuhan Blade kamu
        $cartItems = collect($cart)->map(function ($item, $key) {
            return (object) [
                'id' => $key, // Ini untuk tombol hapus (produkID_ukuran)
                'quantity' => $item['quantity'],
                'size' => $item['size'],
                'product' => (object) [
                    'nama_jaket' => $item['name'],
                    'harga' => $item['price']
                ]
            ];
        });

        // Menghitung total untuk variabel $total di Blade
        $total = $cartItems->sum(function ($item) {
            return $item->product->harga * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'total'));
    }

    // 2. Menambah Produk ke Keranjang (POST)
    public function addToCart(Request $request, $productId)
    {
        $request->validate(['size' => 'required']);

        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);

        // Buat kunci unik (ID + Ukuran) agar ukuran S dan M tidak saling timpa
        $cartKey = $productId . '_' . $request->size;

       if(isset($cart[$cartKey])) {
    $cart[$cartKey]['quantity']++;
} else {
    $cart[$cartKey] = [
        "id" => $product->id, // BARIS INI WAJIB ADA DAN SAMA PERSIS
        "name" => $product->nama_jaket,
        "quantity" => 1,
        "price" => $product->harga,
        "size" => $request->size
    ];
}

        session()->put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambah!');
    }

    // 3. Menghapus Produk dari Keranjang
    public function destroy($id)
    {
        $cart = session()->get('cart', []);
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Produk dihapus!');
    }

    // 4. Proses Checkout (Logika Pengurangan Stok & Laporan)
    public function checkout()
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->back()->with('error', 'Keranjang kosong!');
    }

    foreach ($cart as $item) {
        // PENGAMAN: Cek apakah 'id' dan 'size' ada sebelum diproses
        if (isset($item['id']) && isset($item['size'])) {
            $product = \App\Models\Product::find($item['id']);

            if ($product) {
                $stokField = 'stok_' . strtolower($item['size']);

                // Pastikan stok cukup
                if ($product->$stokField >= $item['quantity']) {
                    // 1. Kurangi Stok
                    $product->$stokField -= $item['quantity'];
                    $product->save();

                    // 2. Catat Laporan
                    \App\Models\Sale::create([
                        'user_id' => auth()->id(),
                        'nama_produk' => $item['name'],
                        'ukuran' => $item['size'],
                        'jumlah' => $item['quantity'],
                        'total_harga' => $item['price'] * $item['quantity'],
                    ]);
                }
            }
        }
    }

    // Kosongkan keranjang setelah selesai
    session()->forget('cart');

    return redirect()->route('dashboard')->with('success', 'Pembayaran Berhasil!');
}
}
