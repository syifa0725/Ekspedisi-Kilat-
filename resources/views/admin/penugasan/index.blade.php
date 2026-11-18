
@extends('layouts.admin')

@section('title', 'Manajemen Penugasan Kurir')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Manajemen Penugasan Kurir</h2>
        <p>Daftar penugasan paket kepada kurir.</p>
    </div>

    <a href="{{ route('admin.penugasan.create') }}" class="btn btn-primary">
        + Tambah Penugasan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nomor Resi</th>
                        <th>Nama Penerima</th>
                        <th>Nama Kurir</th>
                        <th>Tanggal Penugasan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penugasan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->paket->nomor_resi ?? '-' }}</td>
                            <td>{{ $item->paket->nama_penerima ?? '-' }}</td>
                            <td>{{ $item->kurir->nama ?? '-' }}</td>
                            <td>{{ $item->tanggal_penugasan }}</td>
                            <td>
                                @if($item->status_penugasan == 'Aktif')
                                    <span class="badge bg-success">Aktif</span>
                                @elseif($item->status_penugasan == 'Selesai')
                                    <span class="badge bg-primary">Selesai</span>
                                @else
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status_penugasan == 'Aktif')
                                    <form action="{{ route('admin.penugasan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin membatalkan penugasan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data penugasan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
