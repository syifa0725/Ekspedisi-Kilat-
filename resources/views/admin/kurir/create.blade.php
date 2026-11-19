
@extends('layouts.admin')

@section('title', 'Tambah Kurir')

@section('content')

<div class="mb-4">
    <h2>Tambah Kurir</h2>
    <p>Masukkan data kurir baru.</p>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ url('/admin/kurir') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Kurir</label>
                <input type="text"
                       name="nama"
                       class="form-control"
                       value="{{ old('nama') }}"
                       required>

                @error('nama')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="text"
                       name="nomor_telepon"
                       class="form-control"
                       value="{{ old('nomor_telepon') }}">

                @error('nomor_telepon')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password Awal</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       required>

                @error('password')
                    <small class="text-danger">
                        Password wajib diisi (minimal 6 karakter).
                    </small>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Kurir
            </button>

            <a href="{{ url('/admin/kurir') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection
