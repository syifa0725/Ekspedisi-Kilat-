
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kurir - Ekspedisi Kilat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4">
        <span class="navbar-brand">Ekspedisi Kilat - Admin</span>
    </nav>

    <div class="container mt-4">

        <h2>Tambah Kurir</h2>
        <p>Masukkan data kurir baru.</p>

        <div class="card shadow-sm mt-4">
            <div class="card-body">

                <form action="{{ url('/admin/kurir') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama Kurir</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kode Kurir</label>
                        <input type="text" name="kode_kurir" class="form-control" placeholder="Contoh: KUR-001" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Awal</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Kurir
                    </button>

                    <a href="{{ url('/admin/kurir') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </form>

            </div>
        </div>

    </div>

</body>
</html>
