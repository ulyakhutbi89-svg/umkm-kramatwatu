<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminUmkmController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $umkm = DB::table('umkm')
            ->join('users', 'umkm.user_id', '=', 'users.id')
            ->select(
                'umkm.*',
                'users.name as nama_pemilik'
            )
            ->orderByDesc('umkm.id')
            ->paginate(10);

        return view('admin.umkm', compact('umkm'));
    }

    public function verifikasi(Request $request, $id)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $data = $request->validate([
            'status_verifikasi' => 'required|in:disetujui,ditolak'
        ]);

        $updated = DB::table('umkm')
            ->where('id', $id)
            ->update([
                'status_verifikasi' => $data['status_verifikasi'],
                'updated_at' => now()
            ]);

        abort_if(!$updated, 404);

        return back()->with(
            'success',
            'Status UMKM berhasil diperbarui.'
        );
    }
}