
@extends('layouts.admin')

@section('title', 'Retur Paket')

@section('content')

<div class="mb-4">
    <h2>Retur Paket</h2>
    <p>Daftar paket yang gagal dikirim sebanyak dua kali atau lebih.</p>
</div>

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

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nomor Resi</th>
                        <th>Nama Penerima</th>
                        <th>Kota Tujuan</th>
                        <th>Jumlah Gagal</th>
                        <th>Status</th>
                        <th>Alasan dan Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1; ?>

                    <?php foreach ($paket as $data): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $data->nomor_resi ?></td>
                        <td><?= $data->nama_penerima ?></td>
                        <td><?= $data->kota_tujuan ?></td>
                        <td><?= $data->jumlah_gagal ?></td>
                        <td><?= $data->status ?></td>

                        <td>
                            <form action="<?= route('admin.retur.store', $data->id) ?>" method="POST">
                                <input type="hidden" name="_token" value="<?= csrf_token() ?>">

                                <input type="text"
                                    name="alasan"
                                    class="form-control mb-2"
                                    placeholder="Masukkan alasan retur"
                                    required>

                                <button type="submit" class="btn btn-primary btn-sm">
                                    Proses Retur
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (count($paket) == 0): ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            Tidak ada paket yang perlu diretur.
                        </td>
                    </tr>
                    <?php endif; ?>

                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
