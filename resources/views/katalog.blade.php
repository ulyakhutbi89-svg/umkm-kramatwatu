<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Jajanan Ndes - UMKM Kramatwatu</title>

    <style>
        /* PENGATURAN UMUM */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff8f0;
            margin: 0;
            color: #333;
        }

        /* HEADER WEBSITE */
        header {
            background: #e67e22;
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        header h1 {
            margin: 0 0 10px;
        }

        /* KONTEN UTAMA */
        .container {
            max-width: 1100px;
            margin: auto;
            padding: 25px;
        }

        /* JUDUL DAN MENU */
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

        /* DAFTAR PRODUK */
        .produk {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 20px;
        }

        /* KARTU PRODUK */
        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #ddd;
            text-align: center;
        }

        /* FOTO PRODUK */
        .foto-produk {
            display: block;
            width: 100%;
            height: 210px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .card h3 {
            min-height: 45px;
        }

        /* HARGA PRODUK */
        .harga {
            color: #e67e22;
            font-size: 18px;
            font-weight: bold;
        }

        /* TOMBOL UMUM */
        .tombol {
            display: inline-block;
            background: #e67e22;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-family: Arial, sans-serif;
            font-size: 14px;
            cursor: pointer;
        }

        .tombol:hover {
            background: #ca6b15;
        }

        /* TOMBOL KERANJANG */
        .tombol-keranjang {
            background: #27ae60;
        }

        .tombol-keranjang:hover {
            background: #1e8449;
        }

        .form-keranjang {
            margin-top: 12px;
        }

        /* PESAN NOTIFIKASI */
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

        /* TAMPILAN HP */
        @media (max-width: 600px) {
            .container {
                padding: 15px;
            }

            .menu-atas {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER WEBSITE -->
    <header>
        <h1>JAJANAN NDES</h1>
        <p>Enak, Murah, Bikin Nagih!</p>
        <p>Cemilan simpel, rasa istimewa.</p>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="container">

        <!-- JUDUL KATALOG DAN MENU -->
        <div class="menu-atas">

            <h2>Daftar Menu Jajanan Ndes</h2>

            <!-- PENGUNJUNG BELUM LOGIN -->
            @guest
                <a
                    href="{{ route('login') }}"
                    class="tombol"
                >
                    Login untuk Memesan
                </a>
            @endguest

            <!-- PENGGUNA SUDAH LOGIN -->
            @auth

                @if(auth()->user()->role === 'pembeli')

                    <a
                        href="{{ route('keranjang') }}"
                        class="tombol tombol-keranjang"
                    >
                        Lihat Keranjang
                    </a>

                @else

                    <a
                        href="{{ route('dashboard') }}"
                        class="tombol"
                    >
                        Kembali ke Dashboard
                    </a>

                @endif

            @endauth

        </div>

        <!-- PESAN BERHASIL -->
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

                <!-- KARTU PRODUK -->
                <div class="card">

                    <!-- FOTO PRODUK -->
                    @if($product->foto)

                        <img
                            src="{{ asset('storage/' . $product->foto) }}"
                            alt="{{ $product->nama_menu }}"
                            class="foto-produk"
                            loading="lazy"
                        >

                    @endif

                    <!-- NAMA PRODUK -->
                    <h3>
                        {{ $product->nama_menu }}
                    </h3>

                    <!-- HARGA PRODUK -->
                    <p class="harga">

                        Rp {{ number_format(
                            $product->harga,
                            0,
                            ',',
                            '.'
                        ) }}

                    </p>

                    <!-- TOMBOL LIHAT DETAIL -->
                    <a
                        href="{{ route('produk.detail', $product->id) }}"
                        class="tombol"
                    >
                        Lihat Detail
                    </a>

                    <!-- ================================== -->
                    <!-- FITUR NILAI TAMBAH: LIHAT ULASAN -->
                    <!-- ================================== -->
                     
                    <a
                    href="{{ route('nilai-tambah.ulasan', $product->id) }}"
                    class="tombol"
                    
                    >
                    ⭐ Lihat Ulasan
                </a>

                    <!-- TOMBOL TAMBAH KE KERANJANG -->
                    @auth

                        @if(
                            auth()->user()->role === 'pembeli'
                            && $product->status_tersedia
                        )

                            <form
                                action="{{ route('keranjang.tambah') }}"
                                method="POST"
                                class="form-keranjang"
                            >

                                @csrf

                                <!-- ID PRODUK -->
                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="{{ $product->id }}"
                                >

                                <!-- JUMLAH PRODUK -->
                                <input
                                    type="hidden"
                                    name="qty"
                                    value="1"
                                >

                                <!-- TOMBOL SUBMIT -->
                                <button
                                    type="submit"
                                    class="tombol tombol-keranjang"
                                >
                                    Tambah ke Keranjang
                                </button>

                            </form>

                        @endif

                    @endauth

                </div>

            @empty

                <!-- JIKA TIDAK ADA PRODUK -->
                <p>Belum ada menu tersedia.</p>

            @endforelse

        </div>

    </main>

</body>
</html>