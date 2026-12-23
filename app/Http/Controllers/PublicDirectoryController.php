<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicDirectoryController extends Controller {
    public function index(Request $request) {
        $filters=$request->validate([
          'q'=>'nullable|string|max:100','category_id'=>'nullable|integer|exists:categories,id',
          'umkm_id'=>'nullable|integer|exists:umkm,id','village_id'=>'nullable|integer|exists:villages,id',
          'min_harga'=>'nullable|integer|min:0','max_harga'=>'nullable|integer|min:0',
        ]);
        if (isset($filters['min_harga'],$filters['max_harga']) && $filters['min_harga']>$filters['max_harga'])
            return back()->withErrors(['harga'=>'Harga minimum tidak boleh melebihi maksimum.']);
        $query=DB::table('products as p')
          ->join('umkm as u','p.umkm_id','=','u.id')
          ->join('villages as v','u.village_id','=','v.id')
          ->join('categories as c','p.category_id','=','c.id')
          ->where('u.status_verifikasi','disetujui')
          ->select('p.*','u.nama_usaha','u.id as id_umkm','v.nama_desa','c.nama_kategori');
        if (!empty($filters['q'])) $query->where(function($q) use($filters) {
          $q->where('p.nama_menu','like','%'.$filters['q'].'%')->orWhere('u.nama_usaha','like','%'.$filters['q'].'%');
        });
        if (!empty($filters['category_id'])) $query->where('p.category_id',$filters['category_id']);
        if (!empty($filters['umkm_id'])) $query->where('p.umkm_id',$filters['umkm_id']);
        if (!empty($filters['village_id'])) $query->where('u.village_id',$filters['village_id']);
        if (isset($filters['min_harga'])) $query->where('p.harga','>=',$filters['min_harga']);
        if (isset($filters['max_harga'])) $query->where('p.harga','<=',$filters['max_harga']);
        $products=$query->orderBy('p.nama_menu')->paginate(12)->withQueryString();
        $categories=DB::table('categories')->orderBy('nama_kategori')->get();
        $villages=DB::table('villages')->orderBy('nama_desa')->get();
        $umkms=DB::table('umkm')->where('status_verifikasi','disetujui')->orderBy('nama_usaha')->get();
        return view('fitur.direktori',compact('products','categories','villages','umkms'));
    }
    public function show($id) {
        $usaha=DB::table('umkm as u')
          ->join('users as owner','u.user_id','=','owner.id')
          ->join('villages as v','u.village_id','=','v.id')
          ->where('u.id',$id)->where('u.status_verifikasi','disetujui')
          ->select('u.*','owner.name as pemilik','v.nama_desa')->first();
        abort_if(!$usaha,404);
        $products=DB::table('products')->where('umkm_id',$id)->get();
        return view('fitur.detail-umkm',compact('usaha','products'));
    }
}
