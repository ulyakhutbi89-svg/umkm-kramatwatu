<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create($id)
    {
        abort_unless(auth()->user()->role === 'pembeli', 403);

        $order = DB::table('orders')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        abort_if(!$order, 404);

        return view('pembayaran', compact('order'));
    }

    public function store(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'pembeli', 403);

        $order = DB::table('orders')
            ->where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        abort_if(!$order, 404);

        abort_unless($order->status_pesanan === 'menunggu_bayar', 422);

        $existing = DB::table('payments')
            ->where('order_id', $order->id)
            ->exists();

        if ($existing) {
            return back()->withErrors([
                'payment' => 'Pembayaran sudah pernah dikirim.'
            ]);
        }

        $data = $request->validate([
            'metode_bayar' => 'required|in:cod,transfer',
            'bukti_transfer' => 'required_if:metode_bayar,transfer|nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $bukti = null;

        if ($request->metode_bayar === 'transfer') {
            $bukti = $request->file('bukti_transfer')
                ->store('bukti-transfer', 'local');
        }

        DB::table('payments')->insert([
            'order_id' => $order->id,
            'metode_bayar' => $data['metode_bayar'],
            'bukti_transfer' => $bukti,
            'status_verifikasi' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pembayaran.form', $id)
            ->with('success', 'Metode pembayaran berhasil disimpan.');
    }
}