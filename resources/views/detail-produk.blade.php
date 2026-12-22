<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - Jajanan Ndes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8f0;
            padding: 30px;
        }
        .card {
            max-width: 550px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 3px 10px #ddd;
        }
        h1, .harga {
            color: #e67e22;
        }
        .harga {
            font-size: 24px;
            font-weight: bold;
        }
        .tombol {
            display: inline-block;
            padding: 12px 20px;
            background: #e67e22;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>{{ $product->nama_menu }}</h1>

        <p>{{ $product->deskripsi }}</p>

        <p class="harga">
            Rp {{ number_format($product->harga, 0, ',', '.') }}
        </p>

        <p>
            Status:
            {{ $product->status_tersedia ? 'Tersedia' : 'Habis' }}
        </p>

        <a href="{{ route('katalog') }}" class="tombol">
            Kembali ke Katalog
        </a>
    </div>
</body>
</html>