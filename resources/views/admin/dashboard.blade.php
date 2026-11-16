
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Ekspedisi Kilat</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4">
        <span class="navbar-brand">Ekspedisi Kilat - Admin</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-light">
                Logout
            </button>
        </form>
    </nav>

    <div class="container mt-4">

        <h2>Dashboard Admin</h2>
        <p>Selamat datang di Sistem Ekspedisi Kilat.</p>

        <div class="row mt-4">

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h5>Total Paket</h5>
                    <h2>{{ $jumlahPaket }}</h2>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h5>Total Pelanggan</h5>
                    <h2>{{ $jumlahPelanggan }}</h2>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm p-3">
                    <h5>Kurir Aktif</h5>
                    <h2>{{ $jumlahKurir }}</h2>
                </div>
            </div>

        </div>

    </div>

</body>
</html>
