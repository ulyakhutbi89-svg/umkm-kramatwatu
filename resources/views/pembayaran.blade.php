<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Jajanan Ndes</title>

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
            border-radius: 12px;
        }

        input, select, button {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 12px 0;
        }

        button {
            background: #e67e22;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Pembayaran Pesanan</h1>

    <p>Nomor Pesanan: #{{ $order->id }}</p>

    <h3>
        Total:
        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
    </h3>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach
    @endif

    <form action="{{ route('pembayaran.store', $order->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Metode Pembayaran</label>

        <select name="metode_bayar" id="metode_bayar">
            <option value="cod">Bayar di Tempat (COD)</option>
            <option value="transfer">Transfer Bank</option>
        </select>

        <div id="bukti" style="display:none">

            <label>Upload Bukti Transfer</label>

            <input type="file"
                   name="bukti_transfer"
                   id="bukti_transfer"
                   accept=".jpg,.jpeg,.png">

        </div>

        <button type="submit">
            Simpan Pembayaran
        </button>

    </form>

    <a href="{{ route('katalog') }}">
        Kembali ke Katalog
    </a>

</div>

<script>
    const metode = document.getElementById('metode_bayar');
    const bukti = document.getElementById('bukti');
    const inputBukti = document.getElementById('bukti_transfer');

    function toggleBukti() {
        const transfer = metode.value === 'transfer';

        bukti.style.display = transfer ? 'block' : 'none';
        inputBukti.required = transfer;
    }

    metode.addEventListener('change', toggleBukti);

    toggleBukti();
</script>

</body>
</html>