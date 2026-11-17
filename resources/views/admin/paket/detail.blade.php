
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Paket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h3 class="mb-4">Detail Paket</h3>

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

    <div class="card">
        <div class="card-body">

            <h5>Informasi Paket</h5>
            <hr>

            <p><strong>Nomor Resi:</strong> {{ $paket->nomor_resi }}</p>
            <p><strong>Nama Penerima:</strong> {{ $paket->nama_penerima }}</p>
            <p><strong>Telepon:</strong> {{ $paket->telepon_penerima }}</p>
            <p><strong>Alamat:</strong> {{ $paket->alamat_penerima }}</p>
            <p><strong>Kota Tujuan:</strong> {{ $paket->kota_tujuan }}</p>
            <p><strong>Zona:</strong> {{ $paket->zona }}</p>
            <p><strong>Berat:</strong> {{ $paket->berat }} kg</p>
            <p><strong>Berat Tagihan:</strong> {{ $paket->berat_tagihan }} kg</p>
            <p><strong>Jenis Layanan:</strong> {{ $paket->jenis_layanan }}</p>
            <p><strong>Ongkir:</strong> Rp{{ number_format($paket->ongkir, 0, ',', '.') }}</p>
            <p><strong>Nilai COD:</strong> Rp{{ number_format($paket->nilai_cod, 0, ',', '.') }}</p>
            <p><strong>Biaya COD:</strong> Rp{{ number_format($paket->biaya_cod, 0, ',', '.') }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ $paket->metode_pembayaran }}</p>
            <p><strong>Status:</strong> {{ $paket->status }}</p>

            <hr>

            <h5>Informasi Pengirim</h5>

            <p><strong>Nama Pengirim:</strong> {{ $paket->pelanggan->nama ?? '-' }}</p>

            <hr>

            <h5>Perbarui Status Paket</h5>

            <form action="{{ route('admin.paket.status', $paket->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Status Baru</label>

                    <select name="status" id="status" class="form-select" required>
                        <option value="">Pilih Status</option>
                        <option value="Dikirim">Dikirim</option>
                        <option value="Terkirim">Terkirim</option>
                        <option value="Gagal Kirim">Gagal Kirim</option>
                    </select>

                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan</label>

                    <textarea name="catatan" class="form-control" rows="3"
                        placeholder="Masukkan catatan jika diperlukan"></textarea>

                    @error('catatan')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Status
                </button>
            </form>

            <hr>

            <h5>Riwayat Status</h5>

            @forelse ($paket->riwayatStatus as $riwayat)
                <div class="border rounded p-3 mb-2">
                    <strong>{{ $riwayat->status }}</strong>
                    <p class="mb-1">{{ $riwayat->catatan ?? '-' }}</p>
                    <small>{{ $riwayat->tanggal_waktu }}</small>
                </div>
            @empty
                <p>Belum ada riwayat status.</p>
            @endforelse

            <a href="{{ route('admin.paket.index') }}" class="btn btn-secondary mt-3">
                Kembali
            </a>

        </div>
    </div>

</div>

</body>
</html>
