@extends('fitur.layout')
@section('title','Verifikasi Pembayaran Penjual')
@section('content')
<h1>Verifikasi Pembayaran Penjual</h1>
<p>Bukti transfer hanya dapat diakses pemilik UMKM yang menerima pesanan. Untuk COD, validasi berarti penjual menerima metode pembayarannya, bukan uang sudah diterima.</p>
<div class="scroll"><table><thead><tr><th>Pesanan</th><th>Jumlah</th><th>Metode</th><th>Verifikasi</th><th>Bukti</th><th>Aksi</th></tr></thead><tbody>
@forelse($payments as $p)<tr><td>#{{ $p->order_id }} ({{ $p->status_pesanan }})</td>
<td>Rp {{ number_format($p->total_harga,0,',','.') }}</td><td>{{ strtoupper($p->metode_bayar) }}</td>
<td>{{ $p->status_verifikasi }}</td><td>
@if($p->metode_bayar==='transfer' && $p->bukti_transfer)
<a href="{{ route('fitur.pembayaran.bukti',$p->id) }}">Unduh Bukti</a>@else — @endif</td>
<td>@if($p->status_verifikasi==='menunggu' && $p->status_pesanan==='menunggu_bayar')
<form method="POST" action="{{ route('fitur.pembayaran.verifikasi',$p->id) }}">@csrf @method('PATCH')
<button name="status_verifikasi" value="valid" type="submit">Valid</button>
<button name="status_verifikasi" value="ditolak" class="danger" type="submit">Tolak</button></form>
@endif</td></tr>@empty<tr><td colspan="6">Belum ada pembayaran.</td></tr>@endforelse
</tbody></table></div><div style="margin-top:20px">{{ $payments->links() }}</div>
@endsection
