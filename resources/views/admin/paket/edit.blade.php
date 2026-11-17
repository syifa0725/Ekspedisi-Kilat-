
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket - Ekspedisi Kilat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary px-4">
        <span class="navbar-brand">Ekspedisi Kilat - Admin</span>
    </nav>

    <div class="container mt-4">
        <h2>Edit Paket</h2>
        <p>Ubah data paket yang sudah terdaftar.</p>

        <div class="card shadow-sm mt-4">
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.paket.update', $paket->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Pelanggan</label>
                        <select name="pelanggan_id" class="form-select" required>
                            <option value="">Pilih Pelanggan</option>

                            @foreach ($pelanggan as $data)
                                <option value="{{ $data->id }}"
                                    {{ old('pelanggan_id', $paket->pelanggan_id) == $data->id ? 'selected' : '' }}>
                                    {{ $data->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Penerima</label>
                        <input type="text" name="nama_penerima"
                            class="form-control"
                            value="{{ old('nama_penerima', $paket->nama_penerima) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telepon Penerima</label>
                        <input type="text" name="telepon_penerima"
                            class="form-control"
                            value="{{ old('telepon_penerima', $paket->telepon_penerima) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat Penerima</label>
                        <textarea name="alamat_penerima"
                            class="form-control" rows="3"
                            required>{{ old('alamat_penerima', $paket->alamat_penerima) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kota Tujuan</label>
                        <input type="text" name="kota_tujuan"
                            class="form-control"
                            value="{{ old('kota_tujuan', $paket->kota_tujuan) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Berat (kg)</label>
                        <input type="number" name="berat"
                            class="form-control" step="0.1" min="0.1"
                            value="{{ old('berat', $paket->berat) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Layanan</label>
                        <select name="jenis_layanan" class="form-select" required>
                            <option value="Reguler"
                                {{ old('jenis_layanan', $paket->jenis_layanan) == 'Reguler' ? 'selected' : '' }}>
                                Reguler
                            </option>
                            <option value="Express"
                                {{ old('jenis_layanan', $paket->jenis_layanan) == 'Express' ? 'selected' : '' }}>
                                Express
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nilai COD</label>
                        <input type="number" name="nilai_cod"
                            class="form-control" min="0"
                            value="{{ old('nilai_cod', $paket->nilai_cod ?? 0) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="Tunai"
                                {{ old('metode_pembayaran', $paket->metode_pembayaran) == 'Tunai' ? 'selected' : '' }}>
                                Tunai
                            </option>
                            <option value="Transfer"
                                {{ old('metode_pembayaran', $paket->metode_pembayaran) == 'Transfer' ? 'selected' : '' }}>
                                Transfer
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.paket.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>
            </div>
        </div>
    </div>

</body>
</html>
