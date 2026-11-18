
@extends('layouts.admin')

@section('title', 'Edit Kurir')

@section('content')

<div class="mb-4">
    <h2>Edit Data Kurir</h2>
    <p>Perbarui informasi kurir Ekspedisi Kilat.</p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ url('/admin/kurir/' . $kurir->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Kurir</label>
                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="{{ old('nama', $kurir->nama) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kode Kurir</label>
                <input
                    type="text"
                    name="kode_kurir"
                    class="form-control"
                    value="{{ old('kode_kurir', $kurir->kode_kurir) }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input
                    type="text"
                    name="nomor_telepon"
                    class="form-control"
                    value="{{ old('nomor_telepon', $kurir->nomor_telepon) }}">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ url('/admin/kurir') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection
