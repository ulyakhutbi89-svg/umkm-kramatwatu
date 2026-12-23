<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SellerPaymentVerificationController extends Controller {
    private function seller() { abort_unless(auth()->user()->role==='penjual',403); }
    private function payment($id) {
        return DB::table('payments as p')
          ->join('orders as o','p.order_id','=','o.id')
          ->join('umkm as u','o.umkm_id','=','u.id')
          ->where('p.id',$id)->where('u.user_id',auth()->id())
          ->select('p.*','o.status_pesanan','o.metode_ambil','o.total_harga','o.id as order_id')->first();
    }
    public function index() {
        $this->seller();
        $payments=DB::table('payments as p')
          ->join('orders as o','o.id','=','p.order_id')
          ->join('umkm as u','o.umkm_id','=','u.id')
          ->where('u.user_id',auth()->id())
          ->select('p.*','o.total_harga','o.status_pesanan')
          ->orderByDesc('p.id')->paginate(10);
        return view('fitur.pembayaran',compact('payments'));
    }
    public function proof($id) {
        $this->seller(); $p=$this->payment($id); abort_if(!$p || $p->metode_bayar!=='transfer',404);
        abort_if(!$p->bukti_transfer || !Storage::disk('local')->exists($p->bukti_transfer),404);
        return Storage::disk('local')->download($p->bukti_transfer);
    }
    public function verify(Request $request,$id) {
        $this->seller();
        $data=$request->validate(['status_verifikasi'=>'required|in:valid,ditolak']);
        $p=$this->payment($id); abort_if(!$p,404);
        if ($p->status_verifikasi!=='menunggu' || $p->status_pesanan!=='menunggu_bayar')
            return back()->withErrors(['status'=>'Pembayaran ini tidak bisa diverifikasi ulang atau pesanan sudah berubah.']);
        if ($p->metode_bayar==='transfer' && (!$p->bukti_transfer || !Storage::disk('local')->exists($p->bukti_transfer)))
            return back()->withErrors(['bukti'=>'Bukti transfer tidak ditemukan.']);
        DB::transaction(function() use($id,$p,$data) {
            $changed=DB::table('payments')->where('id',$id)->where('status_verifikasi','menunggu')
              ->update(['status_verifikasi'=>$data['status_verifikasi'],'updated_at'=>now()]);
            if ($changed && $data['status_verifikasi']==='valid')
              DB::table('orders')->where('id',$p->order_id)->where('status_pesanan','menunggu_bayar')
                ->update(['status_pesanan'=>'diproses','updated_at'=>now()]);
        });
        return back()->with('success','Verifikasi pembayaran disimpan.');
    }
}
