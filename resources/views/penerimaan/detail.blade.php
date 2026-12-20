<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Penerimaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Detail Penerimaan</h1>
            </header>

            <main class="main-form">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama barang</th>
                            <th>Harga satuan</th>
                            <th>Jumlah</th>
                            <th>Sub total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tabel as $b)
                        <tr>
                            <td>{{ $b->iddetail_penerimaan }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ number_format($b->harga_satuan_terima, 0, ',', '.') }}</td>
                            <td>{{ $b->jumlah_terima }}</td>
                            <td>{{ number_format($b->sub_total_terima, 0, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('penerimaan.hapusDetail', $b->iddetail_penerimaan) }}">
                                    @csrf
                                    <button type="submit" class="table-hapus">Hapus</button>
                                </form>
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

                    <form method="POST" action="{{ route('penerimaan.storeDetail', $penerimaan) }}">
                        @csrf
                        <label for="barang">Tambah penerimaan</label>
                        <select id="barang" name="idbarang" required>
                            <option value="">--------- pilih barang ---------</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->idbarang }}" data-sisa="{{ $b->sisa }}" @selected(old('idbarang') == $b->idbarang)>
                                    {{ $b->nama }} (sisa {{ $b->sisa }})
                                </option>
                            @endforeach
                        </select>
                        <input type="number" id="jumlah" name="jumlah" min="1" placeholder="Jumlah" value="{{ old('jumlah', 1) }}" required>
                        <button type="submit">Tambah</button>
                    </form>
                    <form action="{{ route('penerimaan.selesai', $penerimaan) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">Selesai</button>
                    </form>
                </div>

            </main>
        </div>
    </div>

</body>
</html>
