<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Retur Penerimaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Retur Penerimaan #{{ $penerimaan }}</h1>
            </header>

            <main class="main-form">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama barang</th>
                            <th>Jumlah</th>
                            <th>Alasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tabel as $b)
                        <tr>
                            <td>{{ $b->iddetail_retur }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ $b->jumlah }}</td>
                            <td>{{ $b->alasan }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">Belum ada retur untuk penerimaan ini.</td>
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

                    <form method="POST" action="{{ route('penerimaan.storeRetur', $penerimaan) }}">
                        @csrf
                        <label for="iddetail_penerimaan">Barang :</label>
                        <select name="iddetail_penerimaan" id="iddetail_penerimaan" required>
                            <option value="">-- Pilih barang --</option>
                            @foreach ($barang as $b)
                            <option value="{{ $b->iddetail_penerimaan }}" @selected(old('iddetail_penerimaan') == $b->iddetail_penerimaan)>{{ $b->nama }} (sisa {{ $b->sisa }})</option>
                            @endforeach
                        </select>

                        <label for="jumlah">Jumlah :</label>
                        <input type="number" name="jumlah" id="jumlah" min="1" value="{{ old('jumlah') }}" required>

                        <label for="alasan">Alasan :</label>
                        <input type="text" name="alasan" id="alasan" maxlength="200" value="{{ old('alasan') }}" required>
                        <button type="submit">Tambah</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
