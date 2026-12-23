@extends('fitur.layout')
@section('title','Laporan Penjualan')
@section('content')
<h1>{{ $role==='admin' ? 'Laporan Seluruh Platform' : 'Laporan Penjualan UMKM Saya' }}</h1>
<p>Perhitungan pendapatan memakai pesanan yang berstatus <b>selesai</b>, termasuk ongkir. Belum dikurangi biaya operasional.</p>
<div class="grid">
<div class="card"><h3>Jumlah UMKM</h3><h2>{{ $jumlahUmkm }}</h2></div>
<div class="card"><h3>Jumlah Transaksi</h3><h2>{{ $pesanan }}</h2></div>
<div class="card"><h3>Pesanan Selesai</h3><h2>{{ $selesai }}</h2></div>
<div class="card"><h3>Total Penjualan</h3><h2>Rp {{ number_format($pendapatan,0,',','.') }}</h2></div>
</div>
<h2>5 Menu Terlaris (Dari Pesanan Selesai)</h2>
<div class="scroll"><table><tr><th>Menu</th><th>Jumlah Terjual</th></tr>
@forelse($top as $p)<tr><td>{{ $p->nama_menu }}</td><td>{{ $p->jumlah }}</td></tr>
@empty<tr><td colspan="2">Belum ada penjualan selesai.</td></tr>@endforelse</table></div>
@endsection
