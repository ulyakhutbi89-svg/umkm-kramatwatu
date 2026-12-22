<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil</title>
</head>
<body style="font-family:Arial;text-align:center;padding:40px">

    <h1>Pesanan Berhasil Dibuat!</h1>

    <p>Nomor Pesanan: #{{ $order->id }}</p>

    <h2>
        Total:
        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
    </h2>

    <p>Status: {{ $order->status_pesanan }}</p>

    <p>Pesanan menunggu proses pembayaran.</p>

    <a href="{{ route('katalog') }}">
        Kembali ke Katalog
    </a>

</body>
</html>