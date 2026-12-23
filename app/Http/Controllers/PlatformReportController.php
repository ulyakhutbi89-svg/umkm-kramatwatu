<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class PlatformReportController extends Controller {
    public function index() {
        $role=auth()->user()->role;
        abort_unless(in_array($role,['admin','penjual'],true),403);
        $sellerIds=$role==='penjual' ? DB::table('umkm')->where('user_id',auth()->id())->pluck('id') : null;
        $base=DB::table('orders');
        if ($sellerIds!==null) $base->whereIn('umkm_id',$sellerIds);
        $pesanan=(clone $base)->count();
        $selesai=(clone $base)->where('status_pesanan','selesai')->count();
        $pendapatan=(clone $base)->where('status_pesanan','selesai')->sum('total_harga');
        $jumlahUmkm=$role==='admin' ? DB::table('umkm')->count() : $sellerIds->count();
        $popular=DB::table('order_items as oi')
          ->join('orders as o','o.id','=','oi.order_id')
          ->join('products as p','p.id','=','oi.product_id')
          ->where('o.status_pesanan','selesai');
        if ($sellerIds!==null) $popular->whereIn('o.umkm_id',$sellerIds);
        $top=$popular->select('p.nama_menu',DB::raw('SUM(oi.qty) as jumlah'))
          ->groupBy('p.id','p.nama_menu')->orderByDesc('jumlah')->limit(5)->get();
        return view('fitur.laporan',compact('role','pesanan','selesai','pendapatan','jumlahUmkm','top'));
    }
}
