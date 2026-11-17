
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Paket - Ekspedisi Kilat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4">
        <span class="navbar-brand">Ekspedisi Kilat - Admin</span>
    </nav>

    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2>Manajemen Paket</h2>
                <p>Daftar seluruh paket yang masuk ke Ekspedisi Kilat.</p>
            </div>

            <a href="{{ route('admin.paket.create') }}" class="btn btn-primary">
                + Tambah Paket
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm mt-4">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nomor Resi</th>
                                <th>Pelanggan</th>
                                <th>Penerima</th>
                                <th>Kota Tujuan</th>
                                <th>Berat</th>
                                <th>Ongkir</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($paket as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->nomor_resi }}</td>
                                    <td>{{ $data->pelanggan->nama ?? '-' }}</td>
                                    <td>{{ $data->nama_penerima }}</td>
                                    <td>{{ $data->kota_tujuan }}</td>
                                    <td>{{ $data->berat }} kg</td>
                                    <td>Rp {{ number_format($data->ongkir, 0, ',', '.') }}</td>

                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $data->status }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('admin.paket.detail', $data->id) }}"
                                           class="btn btn-sm btn-info text-white mb-1">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.paket.edit', $data->id) }}"
                                           class="btn btn-sm btn-warning mb-1">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.paket.destroy', $data->id) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus paket ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger mb-1">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">
                                        Belum ada data paket.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
