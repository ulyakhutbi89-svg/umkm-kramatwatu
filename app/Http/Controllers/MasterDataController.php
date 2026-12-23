<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterDataController extends Controller {
    private function admin() { abort_unless(auth()->user()->role==='admin',403); }
    public function index() {
        $this->admin();
        $categories=DB::table('categories')->orderBy('nama_kategori')->get();
        $villages=DB::table('villages')->orderBy('nama_desa')->get();
        return view('fitur.master',compact('categories','villages'));
    }
    public function categorySave(Request $request, $id=null) {
        $this->admin();
        $d=$request->validate([
            'nama_kategori'=>'required|string|max:255',
            'slug'=>['required','alpha_dash','max:255',Rule::unique('categories','slug')->ignore($id)]
        ]);
        $d['updated_at']=now();
        if ($id) { abort_if(!DB::table('categories')->where('id',$id)->exists(),404); DB::table('categories')->where('id',$id)->update($d); }
        else { $d['created_at']=now(); DB::table('categories')->insert($d); }
        return back()->with('success','Kategori disimpan.');
    }
    public function categoryDelete($id) {
        $this->admin();
        if (DB::table('products')->where('category_id',$id)->exists())
            return back()->withErrors(['kategori'=>'Kategori sedang digunakan produk.']);
        DB::table('categories')->where('id',$id)->delete();
        return back()->with('success','Kategori dihapus.');
    }
    public function villageSave(Request $request,$id=null) {
        $this->admin();
        $d=$request->validate([
          'nama_desa'=>['required','string','max:255',Rule::unique('villages','nama_desa')->ignore($id)],
          'zona'=>'required|string|max:100',
          'tarif_ongkir'=>'required|integer|min:0|max:1000000'
        ]);
        $d['updated_at']=now();
        if ($id) { abort_if(!DB::table('villages')->where('id',$id)->exists(),404); DB::table('villages')->where('id',$id)->update($d); }
        else { $d['created_at']=now(); DB::table('villages')->insert($d); }
        return back()->with('success','Desa dan ongkir disimpan.');
    }
    public function villageDelete($id) {
        $this->admin();
        if (DB::table('umkm')->where('village_id',$id)->exists())
            return back()->withErrors(['desa'=>'Desa sedang digunakan UMKM.']);
        DB::table('villages')->where('id',$id)->delete();
        return back()->with('success','Desa dihapus.');
    }
}
