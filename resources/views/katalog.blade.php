<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Jajanan Ndes - UMKM Kramatwatu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff8f0;
            margin: 0;
            color: #333;
        }

        header {
            background: #e67e22;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        header h1 {
            margin-bottom: 10px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 25px;
        }

        .menu-atas {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .menu-atas h2 {
            margin: 0;
        }

        .produk {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #ddd;
            text-align: center;
        }

        .card h3 {
            min-height: 45px;
        }

        .harga {
            color: #e67e22;
            font-weight: bold;
            font-size: 18px;
        }

        .tombol {
            display: inline-block;
            background: #e67e22;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .tombol:hover {
            background: #ca6b15;
        }

        .tombol-keranjang {
            background: #27ae60;
        }

        .tombol-keranjang:hover {
            background: #1e8449;
        }

        .form-keranjang {
            margin-top: 12px;
        }

        .pesan {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .pesan-sukses {
            background: #d4edda;
            color: #155724;
        }

        .pesan-error {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            .menu-atas {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>
        <h1>JAJANAN NDES</h1>
        <p>Enak, Murah, Bikin Nagih!</p>
        <p>Cemilan simpel, rasa istimewa.</p>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="container">

        <!-- JUDUL DAN TOMBOL KERANJANG -->
        <div class="menu-atas">
            <h2>Daftar Menu Jajanan Ndes</h2>

            @auth
                @if(auth()->user()->role === 'pembeli')
                    <a href="{{ route('keranjang') }}"
                       class="tombol tombol-keranjang">
                        Lihat Keranjang
                    </a>
                @endif
            @endauth
        </div>

        <!-- PESAN SUKSES -->
        @if(session('success'))
            <div class="pesan pesan-sukses">
                {{ session('success') }}
            </div>
        @endif

        <!-- PESAN ERROR -->
        @if($errors->any())
            <div class="pesan pesan-error">
                <strong>Terjadi kesalahan:</strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- DAFTAR PRODUK -->
        <div class="produk">

            @forelse($products as $product)
                <div class="card">

                    <!-- NAMA PRODUK -->
                    <h3>{{ $product->nama_menu }}</h3>

                    <!-- HARGA PRODUK -->
                    <p class="harga">
                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                    </p>

                    <!-- TOMBOL DETAIL PRODUK -->
                    <a href="{{ route('produk.detail', $product->id) }}"
                       class="tombol">
                        Lihat Detail
                    </a>

                    <!-- TOMBOL TAMBAH KE KERANJANG -->
                    @auth
                        @if(auth()->user()->role === 'pembeli' && $product->status_tersedia)
                            <form action="{{ route('keranjang.tambah') }}"
                                  method="POST"
                                  class="form-keranjang">

                                @csrf

                                <input type="hidden"
                                       name="product_id"
                                       value="{{ $product->id }}">

                                <input type="hidden"
                                       name="qty"
                                       value="1">

                                <button type="submit"
                                        class="tombol tombol-keranjang">
                                    Tambah ke Keranjang
                                </button>
                            </form>
                        @endif
                    @endauth

                </div>

            @empty
                <p>Belum ada menu tersedia.</p>
            @endforelse

        </div>

    </main>

</body>
</html>