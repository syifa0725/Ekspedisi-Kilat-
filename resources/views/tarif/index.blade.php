
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tarif</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3>Manajemen Tarif Pengiriman</h3>
    <p>Kelola tarif pengiriman berdasarkan zona tujuan.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Form Tambah Tarif -->
    <div class="card mb-4">
        <div class="card-header">Tambah Tarif</div>

        <div class="card-body">
            <form action="{{ route('manajer.tarif.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Zona</label>
                    <input type="text" name="zona" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Tarif Per Kg</label>
                    <input type="number" name="tarif_per_kg"
                           class="form-control" min="0" step="0.01" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Tarif
                </button>
            </form>
        </div>
    </div>

    <!-- Tabel Tarif -->
    <div class="card">
        <div class="card-header">Daftar Tarif</div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Zona</th>
                        <th>Tarif Per Kg</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tarif as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->zona }}</td>
                            <td>Rp {{ number_format($item->tarif_per_kg, 0, ',', '.') }}</td>

                            <td>
                                @if($item->status_aktif)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <!-- Tombol Edit -->
                                <button type="button" class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editTarif{{ $item->id }}">
                                    Edit
                                </button>

                                <!-- Tombol Ubah Status -->
                                <form action="{{ route('manajer.tarif.status', $item->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')

                                    <button type="submit" class="btn btn-sm btn-warning">
                                        Ubah Status
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal Edit Tarif -->
                        <div class="modal fade" id="editTarif{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <form action="{{ route('manajer.tarif.update', $item->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PUT')

                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Tarif</h5>
                                            <button type="button" class="btn-close"
                                                    data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Zona</label>
                                                <input type="text" name="zona"
                                                       class="form-control"
                                                       value="{{ $item->zona }}" required>
                                            </div>

                                            <div class="mb-3">
                                                <label>Tarif Per Kg</label>
                                                <input type="number" name="tarif_per_kg"
                                                       class="form-control"
                                                       value="{{ $item->tarif_per_kg }}"
                                                       min="0" step="0.01" required>
                                            </div>
                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">
                                                Batal
                                            </button>

                                            <button type="submit" class="btn btn-primary">
                                                Simpan Perubahan
                                            </button>
                                        </div>
                                    </form>

                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data tarif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
