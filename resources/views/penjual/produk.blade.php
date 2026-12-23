<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Kelola Produk Jajanan Ndes</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff8f0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        input, select, textarea {
            padding: 10px;
            margin: 6px 0 12px;
            width: 100%;
            box-sizing: border-box;
        }

        button {
            background: #e67e22;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .produk {
            border: 1px solid #ddd;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Kelola Produk Jajanan Ndes</h1>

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

    <h2>Tambah Produk Baru</h2>

    <form action="{{ route('penjual.produk.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Nama Produk</label>
        <input type="text" name="nama_menu" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi"></textarea>

        <label>Harga</label>
        <input type="number" min="1" name="harga" required>

        <label>Kategori</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>

        <label>Foto Produk</label>
        <input type="file"
               name="foto"
               accept=".jpg,.jpeg,.png">

        <button type="submit">
            Tambah Produk
        </button>
    </form>

    <hr>

    <h2>Daftar Produk</h2>

    @foreach($products as $product)

        <div class="produk">

            <form method="POST"
                  action="{{ route('penjual.produk.update', $product->id) }}">

                @csrf
                @method('PUT')

                <label>Nama Produk</label>
                <input type="text"
                       name="nama_menu"
                       value="{{ $product->nama_menu }}"
                       required>

                <label>Deskripsi</label>
                <textarea name="deskripsi">{{ $product->deskripsi }}</textarea>

                <label>Harga</label>
                <input type="number"
                       name="harga"
                       min="1"
                       value="{{ $product->harga }}"
                       required>

                <label>Kategori</label>
                <select name="category_id">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <label>Status Produk</label>
                <select name="status_tersedia">
                    <option value="1"
                        {{ $product->status_tersedia ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="0"
                        {{ !$product->status_tersedia ? 'selected' : '' }}>
                        Habis
                    </option>
                </select>

                <button type="submit">
                    Simpan Perubahan
                </button>
            </form>

            <form method="POST"
                  action="{{ route('penjual.produk.destroy', $product->id) }}"
                  onsubmit="return confirm('Hapus produk ini?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        style="background:#c0392b">
                    Hapus Produk
                </button>

            </form>

        </div>

    @endforeach

</div>

</body>
</html>