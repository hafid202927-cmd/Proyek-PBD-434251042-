<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pengadaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Daftar Pengadaan</h1>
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
                            <th>Vendor</th>
                            <th>Subtotal Nilai</th>
                            <th>PPN</th>
                            <th>Total Nilai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tabel as $b)
                        <tr>
                            <td>{{ $b->idpengadaan }}</td>
                            <td>{{ $b->date }}</td>
                            <td>{{ $b->nama_vendor }}</td>
                            <td>Rp {{ number_format($b->subtotal_nilai, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($b->ppn, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($b->total_nilai, 0, ',', '.') }}</td>
                            <td>{{ $b->status }}</td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('pengadaan.detail', $b->idpengadaan) }}" class="btn btn-primary btn-sm">
                                        Detail
                                    </a>
                                    <form method="POST" action="{{ route('pengadaan.hapus', $b->idpengadaan) }}">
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

                    <form method="POST" action="{{ route('pengadaan.store') }}">
                        @csrf
                        <label for="vendor">Tambah pengadaan :</label>
                        <select id="vendor" name="vendor_idvendor" required>
                            <option value="">-- pilih vendor --</option>
                            @foreach ($vendor as $v)
                                <option value="{{ $v->idvendor }}" @selected(old('vendor_idvendor') == $v->idvendor)>{{ $v->nama_vendor }}</option>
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
