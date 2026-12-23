<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class UmkmProfileController extends Controller {
    private function seller(): void { abort_unless(auth()->user()->role === 'penjual', 403); }
    public function edit() {
        $this->seller();
        $usaha = DB::table('umkm')->where('user_id', auth()->id())->first();
        $villages = DB::table('villages')->orderBy('nama_desa')->get();
        return view('fitur.profil', compact('usaha', 'villages'));
    }
    public function save(Request $request) {
        $this->seller();
        $data = $request->validate([
          'village_id'=>'required|exists:villages,id', 'nama_usaha'=>'required|string|max:255',
          'alamat'=>'required|string|max:2000', 'jam_buka'=>'required|string|max:100',
          'no_wa'=>'required|regex:/^[0-9]{10,15}$/', 'deskripsi'=>'nullable|string|max:3000',
          'foto'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        $old = DB::table('umkm')->where('user_id',auth()->id())->first();
        $record = collect($data)->except('foto')->all();
        $record['updated_at'] = now();
        if ($request->hasFile('foto')) $record['foto']=$request->file('foto')->store('umkm','public');
        if ($old) {
            // Data yang berubah perlu ditinjau ulang oleh admin.
            $record['status_verifikasi']='pending';
            DB::table('umkm')->where('id',$old->id)->where('user_id',auth()->id())->update($record);
            if (isset($record['foto']) && $old->foto) Storage::disk('public')->delete($old->foto);
        } else {
            $record['user_id']=auth()->id(); $record['status_verifikasi']='pending'; $record['created_at']=now();
            DB::table('umkm')->insert($record);
        }
        return back()->with('success','Profil disimpan dan menunggu verifikasi admin.');
    }
    public function destroy() {
        $this->seller();
        $usaha=DB::table('umkm')->where('user_id',auth()->id())->first();
        abort_if(!$usaha,404);
        if (DB::table('orders')->where('umkm_id',$usaha->id)->exists())
            return back()->withErrors(['profil'=>'Profil tidak dapat dihapus karena telah memiliki pesanan.']);
        // Produk yang masih tersimpan di keranjang pembeli dibersihkan sebelum penghapusan UMKM.
        DB::transaction(function () use ($usaha) {
            $ids=DB::table('products')->where('umkm_id',$usaha->id)->pluck('id');
            DB::table('carts')->whereIn('product_id',$ids)->delete();
            DB::table('products')->where('umkm_id',$usaha->id)->delete();
            DB::table('umkm')->where('id',$usaha->id)->delete();
        });
        if ($usaha->foto) Storage::disk('public')->delete($usaha->foto);
        return redirect()->route('fitur.profil')->with('success','Profil dan produk belum terjual berhasil dihapus.');
    }
}
