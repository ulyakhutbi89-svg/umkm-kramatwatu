<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Keranjang - Jajanan Ndes</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8f0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .btn {
            display: inline-block;
            background: #e67e22;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
        }

        .hapus {
            background: #c0392b;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Keranjang Belanja</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <div style="overflow-x:auto">
        <table>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>

            @forelse($carts as $item)

            <tr>
                <td>{{ $item->nama_menu }}</td>

                <td>
                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                </td>

                <td>{{ $item->qty }}</td>

                <td>
                    Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}
                </td>

                <td>
                    <form method="POST"
                          action="{{ route('keranjang.hapus', $item->id) }}">
                        @csrf
                        @method('DELETE')

                        <button class="btn hapus" type="submit">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>

            @empty
            <tr>
                <td colspan="5">Keranjang masih kosong.</td>
            </tr>
            @endforelse
        </table>
    </div>

    <h2>
        Total: Rp {{ number_format($total, 0, ',', '.') }}
    </h2>

    <a class="btn" href="{{ route('katalog') }}">
        Kembali Belanja
    </a>

    @if($carts->isNotEmpty())
        <a class="btn" href="{{ route('checkout') }}">
            Lanjut Checkout
        </a>
    @endif

</div>

</body>
</html>