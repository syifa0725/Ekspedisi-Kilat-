
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kurir - Ekspedisi Kilat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4">
        <span class="navbar-brand">Ekspedisi Kilat - Admin</span>
    </nav>

    <div class="container mt-4">

        <h2>Edit Data Kurir</h2>
        <p>Perbarui informasi kurir.</p>

        <div class="card shadow-sm mt-4">
            <div class="card-body">

                <form action="{{ url('/admin/kurir/' . $kurir->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama Kurir</label>
                        <input type="text" name="nama" class="form-control"
                               value="{{ $kurir->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kode Kurir</label>
                        <input type="text" name="kode_kurir" class="form-control"
                               value="{{ $kurir->kode_kurir }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" class="form-control"
                               value="{{ $kurir->nomor_telepon }}">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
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
