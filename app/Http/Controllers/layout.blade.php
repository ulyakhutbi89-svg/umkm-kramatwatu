<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','Fitur UMKM Kramatwatu')</title>
<style>
*{box-sizing:border-box}body{margin:0;font:16px Arial,sans-serif;background:#fff8f0;color:#2c2c2c}
header{background:#e67e22;color:#fff;padding:18px}header a{color:white;margin-right:17px}
main{max-width:1050px;margin:25px auto;padding:24px;background:#fff;border-radius:12px}
fieldset{margin:15px 0;padding:15px;border:1px solid #ddd;border-radius:8px}legend{font-weight:bold}
label{display:block;font-weight:bold;margin-top:10px}input,select,textarea{max-width:100%;width:100%;padding:10px;margin:5px 0 12px;border:1px solid #bbb;border-radius:6px}
button,.btn{background:#e67e22;color:#fff;border:0;padding:10px 14px;border-radius:7px;cursor:pointer;text-decoration:none;display:inline-block}
.danger{background:#a82020}p.message{padding:12px;background:#e0f4e7}p.error{color:#a82020}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(235px,1fr));gap:18px}.card{border:1px solid #e5e5e5;padding:15px;border-radius:8px}
table{width:100%;border-collapse:collapse}th,td{border-bottom:1px solid #ddd;padding:10px;text-align:left}.scroll{overflow-x:auto}
img.product{width:100%;height:190px;object-fit:cover;border-radius:8px}
</style></head><body><header><strong>UMKM Kramatwatu</strong><nav>
<a href="{{ route('katalog') }}">Katalog</a><a href="{{ route('fitur.direktori') }}">Direktori</a>
@auth
@if(auth()->user()->role==='admin')<a href="{{ route('fitur.master') }}">Master</a><a href="{{ route('admin.umkm') }}">Verifikasi UMKM</a>@endif
@if(auth()->user()->role==='penjual')<a href="{{ route('fitur.profil') }}">Profil Usaha</a><a href="{{ route('fitur.pembayaran') }}">Pembayaran</a>@endif
@if(auth()->user()->role==='pembeli')<a href="{{ route('fitur.riwayat') }}">Riwayat</a>@endif
@if(in_array(auth()->user()->role,['admin','penjual']))<a href="{{ route('fitur.laporan') }}">Laporan</a>@endif
@endauth
</nav></header><main>
@if(session('success'))<p class="message">{{ session('success') }}</p>@endif
@if($errors->any())@foreach($errors->all() as $error)<p class="error">{{ $error }}</p>@endforeach@endif
@yield('content')
</main></body></html>
