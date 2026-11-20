
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Resi - Priangan Kilat Express</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #EAF5FC;
            color: #667987;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        .judul {
            color: #527D9C;
            font-weight: bold;
        }

        .btn-cek {
            background-color: #A9D5EF;
            color: white;
            border: none;
        }

        .btn-cek:hover {
            background-color: #8CC4E5;
            color: white;
        }

        .info-paket {
            background-color: #F3F6F8;
            border-radius: 10px;
            padding: 15px;
        }

        .riwayat {
            border-left: 4px solid #A9D5EF;
            padding-left: 15px;
            margin-bottom: 20px;
        }

        .badge-status {
            background-color: #A9D5EF;
            color: #527D9C;
        }
    </style>
</head>

<body>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-7">

                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <h2 class="judul text-center">
                            PRIANGAN KILAT EXPRESS
                        </h2>

                        <p class="text-center text-secondary">
                            Lacak pengiriman paket Anda
                        </p>

                        <hr>

                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('cek-resi.cari') }}" method="POST">
                            @csrf

                            <label class="form-label fw-semibold">
                                Nomor Resi
                            </label>

                            <input type="text"
                                name="nomor_resi"
                                class="form-control mb-3"
                                value="{{ old('nomor_resi') }}"
                                placeholder="Masukkan nomor resi"
                                required>

                            <button type="submit" class="btn btn-cek w-100">
                                Cek Resi
                            </button>
                        </form>

                        @if(isset($hasil))

                            <hr>

                            <h5 class="judul">Informasi Paket</h5>

                            <div class="info-paket mb-4">
                                <p>
                                    <strong>Nomor Resi:</strong>
                                    {{ $hasil['nomor_resi'] }}
                                </p>

                                <p>
                                    <strong>Status:</strong>
                                    <span class="badge badge-status">
                                        {{ $hasil['status'] }}
                                    </span>
                                </p>

                                <p class="mb-0">
                                    <strong>Telepon:</strong>
                                    {{ $hasil['telepon'] }}
                                </p>
                            </div>

                            <h5 class="judul mb-3">
                                Riwayat Pengiriman
                            </h5>

                            @forelse($hasil['riwayat'] as $item)

                                <div class="riwayat">
                                    <h6 class="fw-bold">
                                        {{ $item->status }}
                                    </h6>

                                    <p class="mb-1">
                                        {{ $item->catatan }}
                                    </p>

                                    <small class="text-secondary">
                                        {{ $item->tanggal_waktu }}
                                    </small>
                                </div>

                            @empty
                                <p>Belum ada riwayat pengiriman.</p>
                            @endforelse

                        @endif

                    </div>
                </div>

                <p class="text-center text-secondary mt-3">
                    &copy; {{ date('Y') }} Priangan Kilat Express
                </p>

            </div>
        </div>
    </div>

</body>
</html>
