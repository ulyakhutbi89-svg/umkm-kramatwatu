<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan {{ $item->nama_menu }} - Jajanan Ndes</title>
    <style>
        *{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#fff8f0;color:#333}
        header{background:#e67e22;color:#fff;padding:22px;text-align:center}
        main{max-width:900px;margin:24px auto;padding:0 16px}
        .card{background:#fff;border-radius:12px;padding:20px;margin-bottom:18px;box-shadow:0 2px 10px #0001}
        a{color:#ad4c05}label{display:block;font-weight:bold;margin:12px 0 6px}
        textarea,select{width:100%;padding:10px;border:1px solid #aaa;border-radius:7px}
        button,.btn{background:#e67e22;border:0;color:#fff;border-radius:7px;padding:10px 15px;cursor:pointer;text-decoration:none;display:inline-block}
        .danger{background:#b3261e}.muted{color:#666}.alert{padding:12px;background:#e4f6e8;border-radius:7px}
        .error{color:#a00}form.inline{display:inline-block;margin-left:8px}hr{border:0;border-top:1px solid #eee;margin:18px 0}
    </style>
</head>
<body>
<header><h1>⭐ Nilai & Ulasan Produk</h1></header>
<main>
    <p><a href="{{ url('/') }}">← Kembali ke katalog</a></p>
    <section class="card">
        <h2>{{ $item->nama_menu }}</h2>
        <p>Harga: Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
        <p><strong>Rating rata-rata:</strong>
            {{ $stats->jumlah ? number_format($stats->rata_rata, 1, ',', '.') . ' / 5' : 'Belum ada rating' }}
            ({{ $stats->jumlah }} ulasan)
        </p>
    </section>

    @if(session('success')) <p class="alert">{{ session('success') }}</p> @endif
    @if($errors->any())
        <div class="card error"><strong>Periksa isian:</strong><ul>
            @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
        </ul></div>
    @endif

    @auth
        @if(auth()->user()->role === 'pembeli')
            <section class="card">
                <h2>{{ $mine ? 'Ubah Ulasan Saya' : 'Tulis Ulasan' }}</h2>
                <form method="POST" action="{{ route('nilai-tambah.ulasan.simpan', $item->id) }}">
                    @csrf
                    <label for="rating">Nilai (1 sampai 5)</label>
                    <select id="rating" name="rating" required>
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" @selected(old('rating', $mine->rating ?? 5) == $i)>{{ $i }} bintang</option>
                        @endfor
                    </select>
                    <label for="komentar">Komentar (10 sampai 500 karakter)</label>
                    <textarea id="komentar" name="komentar" rows="4" minlength="10" maxlength="500" required>{{ old('komentar', $mine->komentar ?? '') }}</textarea>
                    <p><button type="submit">Simpan Ulasan</button></p>
                </form>
                @if($mine)
                    <form method="POST" action="{{ route('nilai-tambah.ulasan.hapus', $item->id) }}" onsubmit="return confirm('Hapus ulasan Anda?')">
                        @csrf @method('DELETE')
                        <button class="danger" type="submit">Hapus Ulasan Saya</button>
                    </form>
                @endif
            </section>
        @else
            <p class="muted">Hanya akun pembeli yang dapat memberi ulasan.</p>
        @endif
    @else
        <p><a class="btn" href="{{ route('login') }}">Login untuk memberi ulasan</a></p>
    @endauth

    <section class="card">
        <h2>Ulasan Pembeli</h2>
        @forelse($reviews as $review)
            <article>
                <strong>{{ $review->name }}</strong>
                <p>⭐ {{ $review->rating }}/5</p>
                <p>{{ $review->komentar }}</p>
                <small class="muted">{{ $review->created_at }}</small>
            </article><hr>
        @empty
            <p>Belum ada ulasan untuk produk ini.</p>
        @endforelse
        {{ $reviews->links() }}
    </section>
</main>
</body>
</html>
