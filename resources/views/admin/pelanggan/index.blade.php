
@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')

    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h2>Data Pelanggan</h2>
            <p>Daftar seluruh pelanggan Ekspedisi Kilat.</p>
        </div>

        <a href="{{ url('/admin/pelanggan/create') }}" class="btn btn-primary">
            + Tambah Pelanggan
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mt-4 border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>Nomor Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($pelanggan as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nama }}</td>
                                <td>{{ $data->nomor_telepon }}</td>
                                <td>{{ $data->alamat }}</td>
                                <td>
                                    <a href="{{ url('/admin/pelanggan/' . $data->id . '/edit') }}"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ url('/admin/pelanggan/' . $data->id) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    Belum ada data pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

@endsection
