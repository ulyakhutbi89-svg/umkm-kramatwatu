<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class BuyerOrderHistoryController extends Controller {
    public function index() {
        abort_unless(auth()->user()->role==='pembeli',403);
        $orders=DB::table('orders as o')->join('umkm as u','o.umkm_id','=','u.id')
          ->leftJoin('payments as p','p.order_id','=','o.id')
          ->where('o.user_id',auth()->id())
          ->select('o.*','u.nama_usaha','u.no_wa','p.metode_bayar','p.status_verifikasi')
          ->orderByDesc('o.id')->paginate(10);
        return view('fitur.riwayat',compact('orders'));
    }
    public function show($id) {
        abort_unless(auth()->user()->role==='pembeli',403);
        $order=DB::table('orders as o')->join('umkm as u','o.umkm_id','=','u.id')
          ->where('o.id',$id)->where('o.user_id',auth()->id())
          ->select('o.*','u.nama_usaha','u.no_wa')->first();
        abort_if(!$order,404);
        $lines=DB::table('order_items as oi')->join('products as p','oi.product_id','=','p.id')
          ->where('oi.order_id',$order->id)->select('oi.*','p.nama_menu')->get();
        return view('fitur.detail-pesanan',compact('order','lines'));
    }
}
