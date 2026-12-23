<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout Jajanan Ndes</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff8f0;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 650px;
            margin: 20px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #ddd;
        }

        h1 {
            color: #e67e22;
            text-align: center;
        }

        h3 {
            margin-top: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 15px;
        }

        input,
        select,
        textarea,
        button {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px;
            border-radius: 6px;
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        select,
        textarea {
            border: 1px solid #ccc;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            background: #e67e22;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #ca6b15;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 6px;
        }

        .ringkasan {
            background: #fff8f0;
            padding: 15px;
            border-radius: 8px;
        }

        .total {
            color: #e67e22;
            font-size: 20px;
        }

        .kembali {
            display: inline-block;
            margin-top: 15px;
            color: #e67e22;
            text-decoration: none;
        }

        .kembali:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <!-- JUDUL HALAMAN -->
        <h1>Checkout Jajanan Ndes</h1>

        <!-- MENAMPILKAN PESAN ERROR -->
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

        <!-- RINGKASAN BELANJA -->
        <section class="ringkasan">

            <h3>Ringkasan Belanja</h3>

            @foreach($items as $item)
                <p>
                    {{ $item->nama_menu }}
                    ({{ $item->qty }}x)
                </p>
            @endforeach

            <h3>
                Subtotal:
                Rp {{ number_format($subtotal, 0, ',', '.') }}
            </h3>

        </section>

        <!-- FORM CHECKOUT -->
        <form action="{{ route('checkout.store') }}" method="POST">

            @csrf

            <!-- METODE PENGAMBILAN -->
            <label for="metode">Metode Pengambilan</label>

            <select name="metode_ambil" id="metode">

                <option value="ambil_sendiri"
                    {{ old('metode_ambil') === 'ambil_sendiri' ? 'selected' : '' }}>
                    Ambil Sendiri
                </option>

                <option value="antar"
                    {{ old('metode_ambil') === 'antar' ? 'selected' : '' }}>
                    Diantar
                </option>

            </select>

            <!-- DATA PENGIRIMAN -->
            <div id="pengiriman" style="display: none;">

                <!-- PILIHAN DESA -->
                 {{-- PILIHAN 15 DESA KECAMATAN KRAMATWATU --}}
                <label for="desa">Pilih Desa</label>

                <select name="village_id" id="desa">

                    <option value="">-- Pilih Desa --</option>

                    @foreach($villages as $desa)

                        <option
                            value="{{ $desa->id }}"
                            data-ongkir="{{ $desa->tarif_ongkir }}"
                            {{ old('village_id') == $desa->id ? 'selected' : '' }}
                        >
                            {{ $desa->nama_desa }}
                        </option>

                    @endforeach

                </select>

                <!-- ALAMAT LENGKAP -->
                <label for="alamat">Alamat Lengkap</label>

                <textarea
                    name="alamat_kirim"
                    id="alamat"
                    placeholder="Tuliskan alamat pengiriman">{{ old('alamat_kirim') }}</textarea>

            </div>

            <!-- ONGKIR -->
            <p id="ongkir">
                Ongkir: Rp 0
            </p>

            <!-- TOTAL PEMBAYARAN -->
            <h3 id="total" class="total">
                Total:
                Rp {{ number_format($subtotal, 0, ',', '.') }}
            </h3>

            <!-- TOMBOL PESANAN -->
            <button type="submit">
                Buat Pesanan
            </button>

        </form>

        <!-- KEMBALI KE KERANJANG -->
        <a href="{{ route('keranjang') }}" class="kembali">
            Kembali ke Keranjang
        </a>

    </main>

    <!-- JAVASCRIPT PERHITUNGAN TOTAL -->
    <script>
        const metode = document.getElementById('metode');
        const pengiriman = document.getElementById('pengiriman');
        const desa = document.getElementById('desa');
        const alamat = document.getElementById('alamat');
        const ongkirText = document.getElementById('ongkir');
        const totalText = document.getElementById('total');

        const subtotal = @json($subtotal);

        // Format angka menjadi mata uang Rupiah
        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        // Menghitung ongkir dan total pembayaran
        function updateTotal() {

            const antar = metode.value === 'antar';

            // Tampilkan formulir pengiriman jika memilih Diantar
            pengiriman.style.display = antar ? 'block' : 'none';

            // Wajib mengisi desa dan alamat jika memilih Diantar
            desa.required = antar;
            alamat.required = antar;

            // Mengambil tarif ongkir berdasarkan desa
            const pilihan = desa.options[desa.selectedIndex];

            const ongkir = antar
                ? Number(pilihan.dataset.ongkir || 0)
                : 0;

            // Menghitung total
            const total = subtotal + ongkir;

            // Menampilkan ongkir
            ongkirText.textContent =
                'Ongkir: ' + formatRupiah(ongkir);

            // Menampilkan total
            totalText.textContent =
                'Total: ' + formatRupiah(total);
        }

        // Memperbarui perhitungan saat metode berubah
        metode.addEventListener('change', updateTotal);

        // Memperbarui perhitungan saat desa berubah
        desa.addEventListener('change', updateTotal);

        // Jalankan perhitungan ketika halaman dibuka
        updateTotal();
    </script>

</body>
</html>