<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerProductController extends Controller
{
    private function usaha()
    {
        abort_unless(auth()->user()->role === 'penjual', 403);

        $usaha = DB::table('umkm')
            ->where('user_id', auth()->id())
            ->first();

        abort_if(!$usaha, 404);

        return $usaha;
    }

    public function index()
    {
        $usaha = $this->usaha();

        $products = DB::table('products')
            ->where('umkm_id', $usaha->id)
            ->orderByDesc('id')
            ->get();

        $categories = DB::table('categories')->get();

        return view(
            'penjual.produk',
            compact('products', 'categories')
        );
    }

    public function store(Request $request)
    {
        $usaha = $this->usaha();

        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $foto = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')
                ->store('products', 'public');
        }

        DB::table('products')->insert([
            'umkm_id' => $usaha->id,
            'category_id' => $data['category_id'],
            'nama_menu' => $data['nama_menu'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'harga' => $data['harga'],
            'foto' => $foto,
            'status_tersedia' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with(
            'success',
            'Produk berhasil ditambahkan.'
        );
    }

    public function update(Request $request, $id)
    {
        $usaha = $this->usaha();

        $data = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|integer|min:1',
            'category_id' => 'required|exists:categories,id',
            'status_tersedia' => 'required|boolean',
        ]);

        $updated = DB::table('products')
            ->where('id', $id)
            ->where('umkm_id', $usaha->id)
            ->update([
                'nama_menu' => $data['nama_menu'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'harga' => $data['harga'],
                'category_id' => $data['category_id'],
                'status_tersedia' => $data['status_tersedia'],
                'updated_at' => now(),
            ]);

        abort_if(!$updated, 404);

        return back()->with(
            'success',
            'Produk berhasil diperbarui.'
        );
    }

    public function destroy($id)
    {
        $usaha = $this->usaha();

        $digunakan = DB::table('order_items')
            ->where('product_id', $id)
            ->exists();

        if ($digunakan) {
            return back()->withErrors([
                'produk' => 'Produk pernah dipesan. Ubah status menjadi Habis daripada menghapusnya.'
            ]);
        }

        DB::table('carts')
            ->where('product_id', $id)
            ->delete();

        DB::table('products')
            ->where('id', $id)
            ->where('umkm_id', $usaha->id)
            ->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus.'
        );
    }
}