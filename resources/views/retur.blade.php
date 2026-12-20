<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Retur</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="app-shell">
        @include    ('partials.sidebar')

        <div class="app-content">
            <header>
                <h1>Daftar Retur</h1>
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
                            <th>ID Penerimaan</th>
                            <th>Kasir</th>
                            <th>Vendor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tabel as $b)
                        <tr>
                            <td>{{ $b->idretur }}</td>
                            <td>{{ $b->DATE }}</td>
                            <td>{{ $b->idpenerimaan }}</td>
                            <td>{{ $b->username }}</td>
                            <td>{{ $b->nama_vendor }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">Belum ada data retur.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </main>
        </div>
    </div>
</body>
</html>
