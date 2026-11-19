
@extends('layouts.admin')

@section('title', 'Data Kurir')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Data Kurir</h2>
        <p>Daftar seluruh kurir Ekspedisi Kilat.</p>
    </div>

    <a href="{{ url('/admin/kurir/create') }}" class="btn btn-primary">
        + Tambah Kurir
    </a>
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

@endsection
