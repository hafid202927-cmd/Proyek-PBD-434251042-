<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Penerimaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Daftar Penerimaan</h1>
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
                            <th>ID Pengadaan</th>
                            <th>Vendor</th>
                            <th>Penerima</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tabel as $b)
                        <tr>
                            <td>{{ $b->idpenerimaan }}</td>
                            <td>{{ $b->DATE }}</td>
                            <td>{{ $b->idpengadaan }}</td>
                            <td>{{ $b->vendor }}</td>
                            <td>{{ $b->name }}</td>
                            <td>{{ $b->status }}</td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('penerimaan.viewdetail', $b->idpenerimaan) }}" class="btn btn-primary btn-sm">
                                        Detail
                                    </a>
                                    <a href="{{ route('penerimaan.retur', $b->idpenerimaan) }}" class="btn btn-primary btn-sm">
                                        Retur
                                    </a>
                                    <form method="POST" action="{{ route('penerimaan.hapuspenerimaan', $b->idpenerimaan) }}">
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

                    <form method="POST" action="{{ route('penerimaan.store') }}">
                        @csrf
                        <label for="vendor">Tambah penerimaan :</label>
                        <select id="vendor" name="idpengadaan" required>
                            <option value="">-- pilih id pengadaan --</option>
                            @foreach ($list as $l)
                                <option value="{{ $l->idpengadaan }}" @selected(old('idpengadaan') == $l->idpengadaan)>{{ $l->idpengadaan }}</option>
                            @endforeach
                        </select>
                        <button type="submit">Tambah</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
