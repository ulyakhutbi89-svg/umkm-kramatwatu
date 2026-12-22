<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function index()
    {
        $carts = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->where('carts.user_id', auth()->id())
            ->select(
                'carts.id',
                'products.nama_menu',
                'products.harga',
                'carts.qty'
            )
            ->get();

        $total = $carts->sum(function ($item) {
            return $item->harga * $item->qty;
        });

        return view('keranjang', compact('carts', 'total'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'pembeli', 403);

        $data = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty' => 'required|integer|min:1|max:99',
        ]);

        $product = DB::table('products')
            ->join('umkm', 'products.umkm_id', '=', 'umkm.id')
            ->where('products.id', $data['product_id'])
            ->where('products.status_tersedia', true)
            ->where('umkm.status_verifikasi', 'disetujui')
            ->select('products.*')
            ->first();

        if (!$product) {
            return back()->withErrors([
                'product_id' => 'Produk tidak tersedia.'
            ]);
        }

        $userId = auth()->id();

        $existingUmkm = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->where('carts.user_id', $userId)
            ->value('products.umkm_id');

        if ($existingUmkm !== null &&
            (int) $existingUmkm !== (int) $product->umkm_id) {
            return back()->withErrors([
                'cart' => 'Keranjang hanya boleh berisi produk dari satu UMKM.'
            ]);
        }

        $cart = DB::table('carts')
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($cart) {
            if ($cart->qty + $data['qty'] > 99) {
                return back()->withErrors([
                    'qty' => 'Jumlah maksimal 99.'
                ]);
            }

            DB::table('carts')
                ->where('id', $cart->id)
                ->update([
                    'qty' => $cart->qty + $data['qty'],
                    'updated_at' => now()
                ]);
        } else {
            DB::table('carts')->insert([
                'user_id' => $userId,
                'product_id' => $product->id,
                'qty' => $data['qty'],
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        return redirect()->route('keranjang')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        DB::table('carts')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->delete();

        return redirect()->route('keranjang')
            ->with('success', 'Produk dihapus dari keranjang.');
    }
}