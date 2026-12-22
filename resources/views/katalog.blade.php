<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jajanan Ndes - UMKM Kramatwatu</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8f0;
            margin: 0;
        }

        header {
            background: #e67e22;
            color: white;
            text-align: center;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 25px;
        }

        .produk {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #ddd;
            text-align: center;
        }

        .harga {
            color: #e67e22;
            font-weight: bold;
        }

        .tombol {
            display: inline-block;
            background: #e67e22;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header>
    <h1>JAJANAN NDES</h1>
    <p>Enak, Murah, Bikin Nagih!</p>
    <p>Cemilan simpel, rasa istimewa.</p>
</header>

<div class="container">

    <h2>Daftar Menu Jajanan Ndes</h2>

    <div class="produk">

        @forelse($products as $product)

        <div class="card">

            <h3>{{ $product->nama_menu }}</h3>

            <p class="harga">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
            </p>

            <a class="tombol"
               href="{{ route('produk.detail', $product->id) }}">
                Lihat Detail
            </a>

        </div>

        @empty

        <p>Belum ada menu tersedia.</p>

        @endforelse

    </div>

</div>

</body>
</html>