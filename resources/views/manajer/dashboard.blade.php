
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manajer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <h3>Dashboard Manajer</h3>
    <p class="text-muted">Laporan dan ringkasan data Ekspedisi Kilat</p>

    <div class="row g-3 mt-3">

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Paket</h6>
                <h2>{{ $jumlahPaket }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Paket Dikirim</h6>
                <h2>{{ $paketDikirim }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Paket Terkirim</h6>
                <h2>{{ $paketTerkirim }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Paket Gagal Kirim</h6>
                <h2>{{ $paketGagal }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h6>Total Setoran COD</h6>
                <h2>Rp{{ number_format($totalSetoranCod, 0, ',', '.') }}</h2>
            </div>
        </div>

    </div>

    <div class="mt-4">
        <a href="/admin" class="btn btn-secondary">Kembali</a>
    </div>

</div>

</body>
</html>
