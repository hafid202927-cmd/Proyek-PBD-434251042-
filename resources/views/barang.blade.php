<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Barang</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Daftar Barang</h1>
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
                            <th>Jenis</th>
                            <th>Nama</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($barang as $b)
                        <tr>
                            <td>{{ $b->idbarang }}</td>
                            <td>{{ $b->jenis }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->nama_Satuan }}</td>
                            <td>Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                            <td>{{ $b->stock }}</td>
                            <td>
                                <div class="aksi">
                                    <form method="POST" action="{{ route('barang.hapus', $b->idbarang) }}">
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

                    <form method="GET" action="{{ route('barang') }}">
                        <label for="jenis">Filter jenis :</label>
                        <select id="jenis" name="jenis" onchange="this.form.submit()">
                            <option value="">Semua</option>
                            <option value="A" @selected(request('jenis') == 'A')>A</option>
                            <option value="B" @selected(request('jenis') == 'B')>B</option>
                        </select>
                    </form>
                    <p>Jumlah data : <span class="count">{{ $jumlah }}</span></p>

                    <form method="POST" action="{{ route('barang.store') }}">
                        @csrf
                        <label for="tambah_jenis">Tambah barang :</label>
                        <select id="tambah_jenis" name="jenis" required>
                            <option value="">Pilih jenis</option>
                            <option value="B" @selected(old('jenis') == 'B')>Makanan</option>
                            <option value="A" @selected(old('jenis') == 'A')>Minuman</option>
                        </select>
                        <input type="text" id="nama" name="nama" maxlength="45" placeholder="Nama barang" value="{{ old('nama') }}" required>
                        <select id="idsatuan" name="idsatuan" required>
                            <option value="">Pilih satuan</option>
                            @foreach ($satuan as $s)
                                <option value="{{ $s->idsatuan }}" @selected(old('idsatuan') == $s->idsatuan)>{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                        <input type="number" id="harga" name="harga" min="0" step="1" placeholder="Harga" value="{{ old('harga') }}" required>
                        <button type="submit">Tambah</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
