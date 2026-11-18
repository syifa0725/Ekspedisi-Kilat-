
@extends('layouts.admin')

@section('title', 'Riwayat Pengiriman')

@section('content')

<div class="mb-4">
    <h2>Riwayat Pengiriman</h2>
    <p>Daftar seluruh perubahan status paket.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nomor Resi</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Petugas</th>
                        <th>Tanggal dan Waktu</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayat as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->paket->nomor_resi ?? '-' }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>{{ $item->catatan ?? '-' }}</td>
                            <td>{{ $item->user->nama ?? '-' }}</td>
                            <td>{{ $item->tanggal_waktu }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada riwayat pengiriman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
