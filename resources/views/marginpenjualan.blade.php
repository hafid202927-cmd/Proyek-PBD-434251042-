<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Margin Penjualan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Margin Penjualan</h1>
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
                            <th>Dibuat</th>
                            <th>Persen</th>
                            <th>Status</th>
                            <th>User</th>
                            <th>Diperbarui</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tabel as $b)
                        <tr>
                            <td>{{ $b->idmargin_penjualan }}</td>
                            <td>{{ $b->created_at }}</td>
                            <td>{{ $b->persen }}%</td>
                            <td>{{ $b->STATUS }}</td>
                            <td>{{ $b->username }}</td>
                            <td>{{ $b->updated_at }}</td>
                            <td>
                                <div class="aksi">
                                    <form method="POST" action="{{ route('marginpenjualan.aktifkan', $b->idmargin_penjualan) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Aktifkan</button>
                                    </form>
                                    <form method="POST" action="{{ route('marginpenjualan.hapusmargin', $b->idmargin_penjualan) }}">
                                    @csrf
                                    <button type="submit" class="table-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">Belum ada data margin penjualan.</td>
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

                    <form method="POST" action="{{ route('marginpenjualan.store') }}">
                        @csrf
                        <label for="persen">Tambah margin penjualan :</label>
                        <input type="number" id="persen" name="persen" min="0" step="0.01" placeholder="Persen" value="{{ old('persen') }}" required>
                        <button type="submit">Tambah</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
