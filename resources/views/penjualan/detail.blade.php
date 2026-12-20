<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Penjualan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Detail Penjualan #{{ $penjualan }}</h1>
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
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tabel as $b)
                        <tr>
                            <td>{{ $b->iddetail_penjualan }}</td>
                            <td>{{ $b->nama }}</td>
                            <td>{{ number_format($b->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $b->jumlah }}</td>
                            <td>{{ number_format($b->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">Belum ada detail penjualan.</td>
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

                    <form method="POST" action="{{ route('penjualan.storeDetail', $penjualan) }}">
                        @csrf
                        <label for="barang">Tambah barang </label>
                        <select id="barang" name="idbarang" required>
                            <option value="">--------- pilih barang ---------</option>
                            @foreach ($barang as $b)
                                <option value="{{ $b->idbarang }}" data-stock="{{ $b->stock }}" @selected(old('idbarang') == $b->idbarang)>{{ $b->nama }} (stok: {{ $b->stock }})</option>
                            @endforeach
                        </select>
                        <input type="number" id="jumlah" name="jumlah" min="1" placeholder="Jumlah" value="{{ old('jumlah', 1) }}" required>
                        <button type="submit">Tambah</button>
                    </form>
                </div>
            </main>
        </div>
    </div>
    <script>
        var barang = document.getElementById('barang');
        var jumlah = document.getElementById('jumlah');

        function batasiJumlah() {
            var opt = barang.options[barang.selectedIndex];
            var stock = opt && opt.dataset.stock ? parseInt(opt.dataset.stock, 10) : null;

            if (stock === null) {
                jumlah.removeAttribute('max');
                return;
            }

            jumlah.max = stock;
            if (parseInt(jumlah.value, 10) > stock) {
                jumlah.value = stock;
            }
        }

        barang.addEventListener('change', batasiJumlah);
        jumlah.addEventListener('input', batasiJumlah);
        batasiJumlah();
    </script>
</body>
</html>
