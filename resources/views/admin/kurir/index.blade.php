
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kurir - Ekspedisi Kilat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4">
        <span class="navbar-brand">Ekspedisi Kilat - Admin</span>
    </nav>

    <div class="container mt-4">

        <h2>Data Kurir</h2>
        <p>Daftar seluruh kurir Ekspedisi Kilat.</p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm mt-4">
            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Kurir</th>
                            <th>Kode Kurir</th>
                            <th>Nomor Telepon</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($kurir as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nama }}</td>
                                <td>{{ $data->kode_kurir }}</td>
                                <td>{{ $data->nomor_telepon }}</td>
                                <td>
                                    @if ($data->status_aktif)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ url('/admin/kurir/' . $data->id . '/edit') }}"
                                       class="btn btn-warning btn-sm mb-1">
                                        Edit
                                    </a>

                                    <form action="{{ url('/admin/kurir/' . $data->id . '/status') }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PUT')

                                        @if ($data->status_aktif)
                                            <button type="submit"
                                                class="btn btn-danger btn-sm mb-1"
                                                onclick="return confirm('Nonaktifkan akun kurir ini?')">
                                                Nonaktifkan
                                            </button>
                                        @else
                                            <button type="submit"
                                                class="btn btn-success btn-sm mb-1"
                                                onclick="return confirm('Aktifkan akun kurir ini?')">
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>

                                    <form action="{{ url('/admin/kurir/' . $data->id . '/reset-password') }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('PUT')

                                        <button type="submit"
                                            class="btn btn-info btn-sm mb-1"
                                            onclick="return confirm('Reset password kurir ini ke password sementara?')">
                                            Reset Password
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data kurir.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>

    </div>

</body>
</html>
