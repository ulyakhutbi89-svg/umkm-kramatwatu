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

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 3px 10px #ddd;
        }

        h1 {
            color: #e67e22;
        }

        .harga {
            color: #e67e22;
            font-size: 24px;
            font-weight: bold;
        }

        a {
            display: inline-block;
            background: #e67e22;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>{{ $product->nama_menu }}</h1>

    <p>{{ $product->deskripsi }}</p>

    <p class="harga">
        Rp {{ number_format($product->harga, 0, ',', '.') }}
    </p>

    <p>
        Status:
        {{ $product->status_tersedia ? 'Tersedia' : 'Habis' }}
    </p>

    <a href="{{ route('katalog') }}">
        Kembali ke Katalog
    </a>

</div>

</body>
</html>