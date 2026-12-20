<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vendor</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Daftar Vendor</h1>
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
                            <th>Nama Vendor</th>
                            <th>Badan Hukum</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tabel as $b)
                        <tr>
                            <td>{{ $b->idvendor }}</td>
                            <td>{{ $b->nama_vendor }}</td>
                            <td>{{ $b->badan_hukum }}</td>
                            <td>{{ $b->status }}</td>
                            <td>
                                <div class="aksi">
                                    <form method="POST" action="{{ route('vendor.setstatus', $b->idvendor) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Set Status</button>
                                    </form>
                                    <form method="POST" action="{{ route('vendor.hapus', $b->idvendor) }}">
                                    @csrf
                                    <button type="submit" class="table-hapus">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="filter form-samping">
                    @if (session('ok'))
                        <p class="alert-ok">{{ session('ok') }}</p>
                    @endif
                    @if ($errors->any())
                        <p class="alert-err">{{ $errors->first() }}</p>
                    @endif

                    <form method="POST" action="{{ route('vendor.store') }}">
                        @csrf
                        <label for="namavendor">Tambah vendor :</label>
                        <input type="text" id="namavendor" name="namavendor" maxlength="100" placeholder="Nama vendor" value="{{ old('namavendor') }}" required>
                        <input type="text" id="badanhukum" name="badanhukum" maxlength="1" placeholder="Badan hukum" value="{{ old('badanhukum') }}" required>
                        <button type="submit">Tambah</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
