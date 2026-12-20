<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kartu Stok</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Kartu Stok</h1>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </header>

            <main class="main-form">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Jenis Transaksi</th>
                            <th>Masuk</th>
                            <th>Keluar</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tabel as $b)
                        <tr>
                            <td>{{ $b->idkartu_stok }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->jenis_transaksi }}</td>
                            <td>{{ $b->masuk }}</td>
                            <td>{{ $b->keluar }}</td>
                            <td>{{ $b->stock }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">Belum ada data kartu stok.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </main>
        </div>
    </div>
</body>
</html>
