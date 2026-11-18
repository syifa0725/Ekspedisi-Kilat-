
@extends('layouts.admin')

@section('title', 'Edit Pelanggan')

@section('content')

    <h2>Edit Pelanggan</h2>
    <p>Perbarui informasi pelanggan yang sudah terdaftar.</p>

    <div class="card shadow-sm border-0 mt-4">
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

            <form action="{{ url('/admin/pelanggan/' . $pelanggan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           value="{{ old('nama', $pelanggan->nama) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text"
                           name="nomor_telepon"
                           class="form-control"
                           value="{{ old('nomor_telepon', $pelanggan->nomor_telepon) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat"
                              class="form-control"
                              rows="3"
                              required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ url('/admin/pelanggan') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

@endsection
