@extends('fitur.layout')
@section('title','Direktori Kuliner Kramatwatu')
@section('content')
<h1>Direktori UMKM dan Menu</h1>
<form method="GET" action="{{ route('fitur.direktori') }}"><div class="grid">
<div><label>Cari menu / usaha</label><input name="q" value="{{ request('q') }}" placeholder="Cari..." maxlength="100"></div>
<div><label>Kategori</label><select name="category_id"><option value="">Semua</option>@foreach($categories as $c)
<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->nama_kategori }}</option>@endforeach</select></div>
<div><label>UMKM</label><select name="umkm_id"><option value="">Semua</option>@foreach($umkms as $u)
<option value="{{ $u->id }}" @selected(request('umkm_id')==$u->id)>{{ $u->nama_usaha }}</option>@endforeach</select></div>
<div><label>Desa</label><select name="village_id"><option value="">Semua</option>@foreach($villages as $v)
<option value="{{ $v->id }}" @selected(request('village_id')==$v->id)>{{ $v->nama_desa }}</option>@endforeach</select></div>
<div><label>Harga minimal</label><input type="number" min="0" name="min_harga" value="{{ request('min_harga') }}"></div>
<div><label>Harga maksimal</label><input type="number" min="0" name="max_harga" value="{{ request('max_harga') }}"></div>
</div><button>Cari / Filter</button><a class="btn" href="{{ route('fitur.direktori') }}">Reset</a></form>
<div class="grid">@forelse($products as $p)<article class="card">
@if($p->foto)<img class="product" src="{{ asset('storage/'.$p->foto) }}" alt="{{ $p->nama_menu }}">@endif
<h3>{{ $p->nama_menu }}</h3><p>{{ $p->nama_usaha }} · {{ $p->nama_desa }} · {{ $p->nama_kategori }}</p>
<p>Rp {{ number_format($p->harga,0,',','.') }}</p>
<a class="btn" href="{{ route('fitur.umkm.detail',$p->id_umkm) }}">Profil UMKM</a>
<a class="btn" href="{{ route('produk.detail',$p->id) }}">Detail Menu</a>
</article>@empty<p>Tidak ada hasil.</p>@endforelse</div>
<div style="margin-top:20px">{{ $products->links() }}</div>
@endsection
