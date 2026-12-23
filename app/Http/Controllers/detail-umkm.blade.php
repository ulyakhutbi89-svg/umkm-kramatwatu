@extends('fitur.layout')
@section('title','Detail UMKM')
@section('content')
<h1>{{ $usaha->nama_usaha }}</h1>
@if($usaha->foto)<img src="{{ asset('storage/'.$usaha->foto) }}" style="max-width:350px;width:100%" alt="Foto UMKM">@endif
<p>Pemilik: {{ $usaha->pemilik }}</p><p>Alamat: {{ $usaha->alamat }}, {{ $usaha->nama_desa }}</p>
<p>Jam operasional: {{ $usaha->jam_buka }}</p><p>{{ $usaha->deskripsi }}</p>
@php $wa=preg_replace('/\D/','',$usaha->no_wa); if(str_starts_with($wa,'0')) $wa='62'.substr($wa,1); @endphp
<a class="btn" target="_blank" rel="noopener noreferrer" href="{{ 'https://wa.me/'.$wa.'?text='.rawurlencode('Halo, saya ingin bertanya tentang '.$usaha->nama_usaha) }}">Hubungi melalui WhatsApp</a>
<h2>Daftar Menu</h2><div class="grid">@foreach($products as $p)<article class="card">
@if($p->foto)<img class="product" src="{{ asset('storage/'.$p->foto) }}" alt="{{ $p->nama_menu }}">@endif
<b>{{ $p->nama_menu }}</b><p>Rp {{ number_format($p->harga,0,',','.') }}</p>
<a class="btn" href="{{ route('produk.detail',$p->id) }}">Lihat Detail</a>
</article>@endforeach</div>
@endsection
