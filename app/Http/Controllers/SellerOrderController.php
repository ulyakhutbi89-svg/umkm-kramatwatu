<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SellerOrderController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'penjual', 403);

        $orders = DB::table('orders')
            ->join('umkm', 'orders.umkm_id', '=', 'umkm.id')
            ->where('umkm.user_id', auth()->id())
            ->select('orders.*')
            ->orderByDesc('orde*s.id')
            ->paginate(10);*
        return view('penjual-pesa*an', compact('orders'));
    }

    public function update(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'penjual', 403);

        $data = $request->validate([
            'status_pesanan' => 'required|in:diproses,siap_diambil,dikirim,selesai,dibatalkan',
        ]);

        $order = DB::table('orders')
            ->join('umkm', 'orders.umkm_id', '=', 'umkm.id')
            ->where('orders.id', $id)
            ->where('umkm.user_id', auth()->id())
            ->select('orders.*')
            ->first();

        abort_if(!$order, 404);

        $allowed = [
            'menunggu_bayar' => ['dibatalkan'],
            'diproses' => ['siap_diambil', 'dikirim', 'dibatalkan'],
            'siap_diambil' => ['selesai', 'dibatalkan'],
            'dikirim' => ['selesai', 'dibatalkan'],
            'selesai' => [],
            'dibatalkan' => [],
        ];

        $next = $data['status_pesanan'];

        if (!in_array($next, $allowed[$order->status_pesanan] ?? [], true)) {
            return back()->withErrors([
                'status_pesanan' => 'Perubahan status tidak diperbolehkan.'
            ]);
        }

        if ($next === 'dikirim' && $order->metode_ambil !== 'antar') {
            return back()->withErrors([
                'status_pesanan' => 'Pesanan ambil sendiri tidak dapat dikirim.'
            ]);
        }

        if ($next === 'siap_diambil' && $order->metode_ambil !== 'ambil_sendiri') {
            return back()->withErrors([
                'status_pesanan' => 'Pesanan antar tidak dapat berstatus siap diambil.'
            ]);
        }

        DB::table('orders')
            ->where('id', $order->id)
            ->where('status_pesanan', $order->status_pesanan)
            ->update([
                'status_pesanan' => $next,
                'updated_at' => now()
            ]);

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}