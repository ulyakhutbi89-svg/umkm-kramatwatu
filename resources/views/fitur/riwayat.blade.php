@extends('fitur.layout')
@section('title','Riwayat Pesanan Pembeli')
@section('content')
<h1>Riwayat Pesanan Saya</h1>
<div class="scroll"><table><thead><tr><th>No</th><th>UMKM</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Aksi</th></tr></thead><tbody>
@forelse($orders as $o)<tr><td>#{{ $o->id }}</td><td>{{ $o->nama_usaha }}</td>
<td>Rp {{ number_format($o->total_harga,0,',','.') }}</td><td>{{ $o->status_pesanan }}</td>
<td>{{ $o->metode_bayar ?? 'Belum dipilih' }} / {{ $o->status_verifikasi ?? 'Belum ada' }}</td>
<td><a class="btn" href="{{ route('fitur.riwayat.detail',$o->id) }}">Lihat</a></td></tr>
@empty<tr><td colspan="6">Belum ada pesanan.</td></tr>@endforelse</tbody></table></div>
<div style="margin-top:20px">{{ $orders->links() }}</div>
@endsection
