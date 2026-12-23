<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Fitur UMKM Kramatwatu')
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            font-size: 16px;
            background: #fff8f0;
            color: #2c2c2c;
        }

        header {
            background: #e67e22;
            color: white;
            padding: 18px;
        }

        header h2 {
            margin: 0 0 15px;
        }

        header a {
            color: white;
            margin-right: 17px;
            text-decoration: none;
        }

        header a:hover {
            text-decoration: underline;
        }

        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        main {
            max-width: 1050px;
            margin: 25px auto;
            padding: 24px;
            background: white;
            border-radius: 12px;
        }

        fieldset {
            margin: 15px 0;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        legend {
            font-weight: bold;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 10px;
        }

        input,
        select,
        textarea {
            max-width: 100%;
            width: 100%;
            padding: 10px;
            margin: 5px 0 12px;
            border: 1px solid #bbb;
            border-radius: 6px;
        }

        button,
        .btn {
            display: inline-block;
            background: #e67e22;
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 7px;
            cursor: pointer;
            text-decoration: none;
        }

        .danger {
            background: #a82020;
        }

        .message {
            padding: 12px;
            background: #e0f4e7;
            border-radius: 6px;
        }

        .error {
            color: #a82020;
        }

        .grid {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(235px, 1fr));
            gap: 18px;
        }

        .card {
            border: 1px solid #e5e5e5;
            padding: 15px;
            border-radius: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        .scroll {
            overflow-x: auto;
        }

        img.product {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            main {
                margin: 10px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER WEBSITE -->
    <header>

        <h2>UMKM Kramatwatu</h2>

        <!-- MENU NAVIGASI -->
        <nav>

            <a href="{{ route('katalog') }}">
                Katalog
            </a>

            <a href="{{ route('fitur.direktori') }}">
                Direktori
            </a>

            <!-- MENU PENGGUNA YANG SUDAH LOGIN -->
            @auth

                <!-- MENU ADMIN -->
                @if(auth()->user()->role === 'admin')

                    <a href="{{ route('fitur.master') }}">
                        Master Data
                    </a>

                    <a href="{{ route('admin.umkm') }}">
                        Verifikasi UMKM
                    </a>

                @endif

                <!-- MENU PENJUAL -->
                @if(auth()->user()->role === 'penjual')

                    <a href="{{ route('fitur.profil') }}">
                        Profil Usaha
                    </a>

                    <a href="{{ route('fitur.pembayaran') }}">
                        Verifikasi Pembayaran
                    </a>

                @endif

                <!-- MENU PEMBELI -->
                @if(auth()->user()->role === 'pembeli')

                    <a href="{{ route('fitur.riwayat') }}">
                        Riwayat Pesanan
                    </a>

                    <a href="{{ route('keranjang') }}">
                        Keranjang
                    </a>

                @endif

                <!-- MENU LAPORAN -->
                @if(
                    auth()->user()->role === 'admin' ||
                    auth()->user()->role === 'penjual'
                )

                    <a href="{{ route('fitur.laporan') }}">
                        Laporan
                    </a>

                @endif

                <!-- DASHBOARD -->
                <a href="{{ route('dashboard') }}">
                    Dashboard
                </a>

            @endauth

            <!-- MENU TAMU -->
            @guest

                <a href="{{ route('login') }}">
                    Login
                </a>

                <a href="{{ route('register') }}">
                    Daftar
                </a>

            @endguest

        </nav>

    </header>

    <!-- KONTEN UTAMA -->
    <main>

        <!-- PESAN SUKSES -->
        @if(session('success'))

            <p class="message">
                {{ session('success') }}
            </p>

        @endif

        <!-- PESAN ERROR -->
        @if($errors->any())

            <div class="error">

                <strong>Terjadi kesalahan:</strong>

                <ul>
                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach
                </ul>

            </div>

        @endif

        <!-- KONTEN DARI HALAMAN LAIN -->
        @yield('content')

    </main>

</body>
</html>