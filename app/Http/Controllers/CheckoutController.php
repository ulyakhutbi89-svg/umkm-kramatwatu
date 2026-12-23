<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'pembeli', 403);

        $items = DB::table('carts')
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->where('carts.user_id', auth()->id())
            ->select('carts.qty', 'products.harga', 'products.nama_menu')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('keranjang');
        }

        $subtotal = $items->sum(
            fn ($item) => $item->harga * $item->qty
        );

        $villages = DB::table('villages')
        ->orderBy('nama_desa', 'asc')
        ->get();

        return view('checkout', compact(
            'items', 'subtotal', 'villages'
        ));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'pembeli', 403);

        $data = $request->validate([
            'metode_ambil' => 'required|in:ambil_sendiri,antar',
            'village_id' => 'required_if:metode_ambil,antar|nullable|exists:villages,id',
            'alamat_kirim' => 'required_if:metode_ambil,antar|nullable|string|max:500',
        ]);

        $userId = auth()->id();

        $orderId = DB::transaction(function () use ($data, $userId) {

            $items = DB::table('carts')
                ->join('products', 'carts.product_id', '=', 'products.id')
                ->join('umkm', 'products.umkm_id', '=', 'umkm.id')
                ->where('carts.user_id', $userId)
                ->where('products.status_tersedia', true)
                ->where('umkm.status_verifikasi', 'disetujui')
                ->select(
                    'carts.product_id',
                    'carts.qty',
                    'products.harga',
                    'products.umkm_id'
                )
                ->get();

            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang kosong atau produk tidak tersedia.'
                ]);
            }

            if ($items->pluck('umkm_id')->unique()->count() !== 1) {
                throw ValidationException::withMessages([
                    'cart' => 'Pesanan harus berasal dari satu UMKM.'
                ]);
            }

            $jumlahCart = DB::table('carts')
                ->where('user_id', $userId)
                ->count();

            if ($jumlahCart !== $items->count()) {
                throw ValidationException::withMessages([
                    'cart' => 'Ada produk yang tidak tersedia. Periksa keranjang.'
                ]);
            }

            $subtotal = $items->sum(
                fn ($item) => $item->harga * $item->qty
            );

            $ongkir = 0;
            $alamat = null;

            if ($data['metode_ambil'] === 'antar') {
                $desa = DB::table('villages')
                    ->where('id', $data['village_id'])
                    ->first();

                if (!$desa) {
                    throw ValidationException::withMessages([
                        'village_id' => 'Desa tidak ditemukan.'
                    ]);
                }

                $ongkir = $desa->tarif_ongkir;

                $alamat = $data['alamat_kirim'] .
                    ', ' . $desa->nama_desa;
            }

            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $userId,
                'umkm_id' => $items->first()->umkm_id,
                'metode_ambil' => $data['metode_ambil'],
                'alamat_kirim' => $alamat,
                'ongkir' => $ongkir,
                'total_harga' => $subtotal + $ongkir,
                'status_pesanan' => 'menunggu_bayar',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($items as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'harga_satuan' => $item->harga,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('carts')
                ->where('user_id', $userId)
                ->delete();

            return $orderId;
        });

        return redirect()->route('pembayaran.form', $orderId);
    }

    public function sukses($id)
    {
        $order = DB::table('orders')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        abort_if(!$order, 404);

        return view('pesanan-sukses', compact('order'));
    }
}