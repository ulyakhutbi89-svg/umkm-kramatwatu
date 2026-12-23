@extends('fitur.layout')
@section('title','Detail Riwayat Pesanan')
@section('content')
<h1>Pesanan #{{ $order->id }}</h1><p>UMKM: {{ $order->nama_usaha }}</p>
<p>Status: {{ $order->status_pesanan }}</p><p>Metode ambil: {{ $order->metode_ambil }}</p>
<div class="scroll"><table><tr><th>Menu</th><th>Jumlah</th><th>Harga</th></tr>
@foreach($lines as $line)<tr><td>{{ $line->nama_menu }}</td><td>{{ $line->qty }}</td>
<td>Rp {{ number_format($line->harga_satuan,0,',','.') }}</td></tr>@endforeach</table></div>
<p>Ongkir: Rp {{ number_format($order->ongkir,0,',','.') }}</p><h2>Total: Rp {{ number_format($order->total_harga,0,',','.') }}</h2>
@php $wa=preg_replace('/\D/','',$order->no_wa); if(str_starts_with($wa,'0')) $wa='62'.substr($wa,1); @endphp
<a class="btn" target="_blank" rel="noopener noreferrer" href="{{ 'https://wa.me/'.$wa.'?text='.rawurlencode('Halo, saya ingin bertanya tentang pesanan #'.$order->id.' di '.$order->nama_usaha) }}">Hubungi Penjual via WhatsApp</a>
<a class="btn" href="{{ route('fitur.riwayat') }}">Kembali</a>
@endsection
