@extends('fitur.layout')
@section('title','Profil UMKM')
@section('content')
<h1>Kelola Profil UMKM</h1>
@if($usaha)<p>Status: <b>{{ $usaha->status_verifikasi }}</b>. Setiap perubahan profil memerlukan persetujuan ulang admin.</p>
@if($usaha->foto)<img src="{{ asset('storage/'.$usaha->foto) }}" alt="Foto toko" style="max-width:250px">@endif
@else<p>Belum ada profil UMKM. Isi formulir berikut untuk mendaftar.</p>@endif
<form method="POST" action="{{ route('fitur.profil.simpan') }}" enctype="multipart/form-data">@csrf
<label>Nama usaha</label><input required name="nama_usaha" value="{{ old('nama_usaha',$usaha->nama_usaha ?? '') }}">
<label>Desa</label><select name="village_id" required><option value="">Pilih desa</option>@foreach($villages as $v)
<option value="{{ $v->id }}" @selected(old('village_id',$usaha->village_id ?? '')==$v->id)>{{ $v->nama_desa }}</option>@endforeach</select>
<label>Alamat lengkap</label><textarea name="alamat" required>{{ old('alamat',$usaha->alamat ?? '') }}</textarea>
<label>Jam buka (contoh 10:00 - 21:00 WIB)</label><input name="jam_buka" required value="{{ old('jam_buka',$usaha->jam_buka ?? '') }}">
<label>No WhatsApp (angka saja, misalnya 083870870222)</label><input name="no_wa" required value="{{ old('no_wa',$usaha->no_wa ?? '') }}">
<label>Deskripsi usaha</label><textarea name="deskripsi">{{ old('deskripsi',$usaha->deskripsi ?? '') }}</textarea>
<label>Foto UMKM (maksimum 2 MB)</label><input type="file" name="foto" accept="image/png,image/jpeg,image/webp">
<button type="submit">{{ $usaha ? 'Simpan Perubahan' : 'Daftarkan UMKM' }}</button></form>
@if($usaha)<form action="{{ route('fitur.profil.hapus') }}" method="POST" onsubmit="return confirm('Hapus profil dan menu yang belum memiliki pesanan?')">@csrf @method('DELETE')
<button class="danger" type="submit">Hapus profil UMKM</button></form>@endif
@endsection
