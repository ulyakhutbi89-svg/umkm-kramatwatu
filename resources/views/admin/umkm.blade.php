<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Verifikasi UMKM - Admin</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fff8f0;
            margin: 0;
            padding: 25px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px #ddd;
        }

        h1 {
            color: #e67e22;
            margin-bottom: 10px;
        }

        .deskripsi {
            color: #666;
            margin-bottom: 25px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #e67e22;
            color: white;
        }

        tr:hover {
            background: #fff8f0;
        }

        button {
            padding: 10px 15px;
            border: none;
            border-radius: 6px;
            color: white;
            cursor: pointer;
            margin: 3px;
        }

        .setujui {
            background: #27ae60;
        }

        .setujui:hover {
            background: #1e8449;
        }

        .tolak {
            background: #e74c3c;
        }

        .tolak:hover {
            background: #c0392b;
        }

        .pesan {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .sukses {
            background: #d4edda;
            color: #155724;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
        }

        .pagination {
            margin-top: 20px;
        }

        .kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #e67e22;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }

        .kembali:hover {
            background: #ca6b15;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 15px;
            }

            th,
            td {
                padding: 8px;
                font-size: 13px;
            }

            button {
                padding: 8px;
            }
        }
    </style>
</head>

<body>

    <main class="container">

        <!-- JUDUL HALAMAN -->
        <h1>Verifikasi UMKM</h1>

        <p class="deskripsi">
            Halaman Administrasi UMKM Kuliner Kramatwatu
        </p>

        <!-- PESAN BERHASIL -->
        @if(session('success'))
            <div class="pesan sukses">
                {{ session('success') }}
            </div>
        @endif

        <!-- PESAN ERROR -->
        @if($errors->any())
            <div class="pesan error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- TABEL DAFTAR UMKM -->
        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama UMKM</th>
                        <th>Nama Pemilik</th>
                        <th>Status Verifikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($umkm as $usaha)
                        <tr>

                            <!-- NOMOR -->
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <!-- NAMA UMKM -->
                            <td>
                                {{ $usaha->nama_usaha }}
                            </td>

                            <!-- NAMA PEMILIK -->
                            <td>
                                {{ $usaha->nama_pemilik }}
                            </td>

                            <!-- STATUS VERIFIKASI -->
                            <td>
                                {{ ucfirst($usaha->status_verifikasi) }}
                            </td>

                            <!-- TOMBOL AKSI -->
                            <td>
                                <form
                                    action="{{ route('admin.umkm.verifikasi', $usaha->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <button
                                        type="submit"
                                        name="status_verifikasi"
                                        value="disetujui"
                                        class="setujui">
                                        Setujui
                                    </button>

                                    <button
                                        type="submit"
                                        name="status_verifikasi"
                                        value="ditolak"
                                        class="tolak">
                                        Tolak
                                    </button>

                                </form>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="5">
                                Belum ada UMKM yang terdaftar.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

        <!-- PAGINATION -->
        <div class="pagination">
            {{ $umkm->links() }}
        </div>

        <!-- KEMBALI KE DASHBOARD -->
        <a href="{{ route('dashboard') }}"
           class="kembali">
            Kembali ke Dashboard
        </a>

    </main>

</body>
</html>