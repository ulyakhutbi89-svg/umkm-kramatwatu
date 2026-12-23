@extends('fitur.layout')
@section('title','Master Kategori Desa dan Ongkir')
@section('content')
<h1>Master Data: Kategori, Desa, Zona, dan Ongkir</h1>
<p>Admin menentukan tarif ongkir resmi. Angka 0 berarti gratis ongkir, gunakan hanya jika memang disetujui.</p>
<fieldset><legend>Tambah Kategori</legend><form method="POST" action="{{ route('fitur.kategori.buat') }}">@csrf
<label>Nama Kategori</label><input required name="nama_kategori" placeholder="Camilan">
<label>Slug unik</label><input required name="slug" placeholder="camilan">
<button>Tambah Kategori</button></form></fieldset>
<h2>Kategori Tersimpan</h2>
@foreach($categories as $cat)<fieldset><legend>{{ $cat->nama_kategori }}</legend>
<form method="POST" action="{{ route('fitur.kategori.ubah',$cat->id) }}">@csrf @method('PUT')
<label>Nama</label><input required name="nama_kategori" value="{{ $cat->nama_kategori }}">
<label>Slug</label><input required name="slug" value="{{ $cat->slug }}"><button>Simpan</button></form>
<form method="POST" action="{{ route('fitur.kategori.hapus',$cat->id) }}">@csrf @method('DELETE')<button class="danger">Hapus</button></form>
</fieldset>@endforeach
<fieldset><legend>Tambah Desa</legend><form method="POST" action="{{ route('fitur.desa.buat') }}">@csrf
<label>Nama Desa</label><input name="nama_desa" required>
<label>Zona</label><input name="zona" required placeholder="Zona 1">
<label>Tarif ongkir (Rp)</label><input type="number" name="tarif_ongkir" min="0" required>
<button>Tambah Desa</button></form></fieldset>
<h2>Desa & Ongkir Terdaftar</h2>
@foreach($villages as $desa)<fieldset><legend>{{ $desa->nama_desa }}</legend>
<form method="POST" action="{{ route('fitur.desa.ubah',$desa->id) }}">@csrf @method('PUT')
<label>Nama Desa</label><input name="nama_desa" required value="{{ $desa->nama_desa }}">
<label>Zona</label><input name="zona" required value="{{ $desa->zona }}">
<label>Ongkir Rp</label><input name="tarif_ongkir" type="number" min="0" required value="{{ $desa->tarif_ongkir }}"><button>Simpan</button></form>
<form method="POST" action="{{ route('fitur.desa.hapus',$desa->id) }}">@csrf @method('DELETE')<button class="danger">Hapus</button></form>
</fieldset>@endforeach
@endsection
