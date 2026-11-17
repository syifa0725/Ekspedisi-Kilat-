
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Setoran COD</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3 class="mb-4">Manajemen Setoran COD</h3>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">

            <h5>Catat Setoran COD</h5>
            <hr>

            <form action="{{ route('admin.setoran-cod.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pilih Paket COD</label>

                    <select name="paket_id" class="form-select" required>
                        <option value="">Pilih Paket</option>

                        @foreach ($paketCod as $paket)
                            <option value="{{ $paket->id }}">
                                {{ $paket->nomor_resi }} -
                                {{ $paket->nama_penerima }} -
                                Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>

                    @if ($paketCod->isEmpty())
                        <small class="text-muted">
                            Belum ada paket COD terkirim yang belum disetorkan.
                        </small>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary"
                    {{ $paketCod->isEmpty() ? 'disabled' : '' }}>
                    Simpan Setoran
                </button>
            </form>

        </div>
    </div>

    <div class="card">
        <div class="card-body">

            <h5>Daftar Setoran COD</h5>
            <hr>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Resi</th>
                            <th>Nama Penerima</th>
                            <th>Jumlah Setoran</th>
                            <th>Admin</th>
                            <th>Tanggal Setoran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($setoran as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->paket->nomor_resi }}</td>
                                <td>{{ $item->paket->nama_penerima }}</td>
                                <td>
                                    Rp{{ number_format($item->jumlah_setoran, 0, ',', '.') }}
                                </td>
                                <td>{{ $item->admin->nama ?? $item->admin->name ?? '-' }}</td>
                                <td>{{ $item->tanggal_setoran }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data setoran COD.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <a href="/admin" class="btn btn-secondary mt-3">
    Kembali
</a>

</div>

</body>
</html>
