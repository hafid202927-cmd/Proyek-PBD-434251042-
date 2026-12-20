<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Pengadaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Detail Pengadaan</h1>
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
                            <td>{{ $b->iddetail_pengadaan }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ number_format($b->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $b->jumlah }}</td>
                            <td>{{ number_format($b->sub_total, 0, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('pengadaan.hapusDetail', $b->iddetail_pengadaan) }}">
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

                    <form  method="POST" action="{{ route('pengadaan.storeDetail', $pengadaan) }}">
                        @csrf
                        <label for="barang">Tambah barang </label>
                        <select id="barang" name="idbarang" required>
                            <option value="">--------- pilih barang ---------</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->idbarang }}" data-harga="{{ $b->harga }}" @selected(old('idbarang') == $b->idbarang)>{{ $b->nama }}</option>
                            @endforeach
                        </select>
                        <input type="number" id="harga" name="harga" min="1" placeholder="Harga" value="{{ old('harga') }}" required>
                        <input type="number" id="jumlah" name="jumlah" min="1" placeholder="Jumlah" value="{{ old('jumlah', 1) }}" required>
                        <button type="submit">Tambah</button>
                    </form>
                </div>

            </main>
        </div>
    </div>

    <script>
        document.getElementById('barang').addEventListener('change', function () {
            var opt = this.options[this.selectedIndex];
            if (opt.dataset.harga) {
                document.getElementById('harga').value = opt.dataset.harga;
            }
        });
    </script>
</body>
</html>
