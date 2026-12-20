<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Penjualan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Daftar Penjualan</h1>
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
                            <th>Waktu</th>
                            <th>Subtotal Nilai</th>
                            <th>PPN</th>
                            <th>Margin</th>
                            <th>Total Harga</th>
                            <th>Kasir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tabel as $b)
                        <tr>
                            <td>{{ $b->idpenjualan }}</td>
                            <td>{{ $b->{'DATE(penjualan.created_at)'} }}</td>
                            <td>Rp {{ number_format($b->subtotal_nilai, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($b->ppn, 0, ',', '.') }}</td>
                            <td>{{ $b->persen }}%</td>
                            <td>Rp {{ number_format($b->total_nilai, 0, ',', '.') }}</td>
                            <td>{{ $b->username }}</td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('penjualan.detail', $b->idpenjualan) }}" class="btn btn-primary btn-sm">
                                        Detail
                                    </a>
                                    <form method="POST" action="{{ route('penjualan.hapus', $b->idpenjualan) }}">
                                    @csrf
                                    <button type="submit" class="table-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">Belum ada data penjualan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="filter form-samping">
                    @if (session('ok'))
                        <p class="alert-ok">{{ session('ok') }}</p>
                    @endif
                    @if ($errors->any())
                        <p class="alert-err">{{ $errors->first() }}</p>
                    @endif

                    <form method="POST" action="{{ route('penjualan.store') }}">
                        @csrf
                        <label for="penjualan">Tambah penjualan :</label>
                        <button type="submit">Tambah</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
