@extends('layouts.admin')

@section('title', 'Tambah Penugasan Kurir')

@section('content')

<div class="container-fluid">

    <h2>Tambah Penugasan Kurir</h2>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card p-4 mt-3">

        <form action="{{ route('admin.penugasan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Paket</label>

                <select name="paket_id" class="form-select" required>
                    <option value="">-- Pilih Paket --</option>

                    @foreach($paket as $item)
                        <option value="{{ $item->id }}"
                            {{ old('paket_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nomor_resi }} - {{ $item->nama_penerima }} ({{ $item->status }})
                        </option>
                    @endforeach
                </select>

                @if($paket->isEmpty())
                    <small class="text-danger">
                        Tidak ada paket Transit atau Gagal Kirim yang bisa ditugaskan.
                    </small>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Kurir</label>

                <select name="kurir_id" class="form-select" required>
                    <option value="">-- Pilih Kurir --</option>

                    @foreach($kurir as $item)
                        <option value="{{ $item->id }}"
                            {{ old('kurir_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama }} - {{ $item->kode_kurir }}
                        </option>
                    @endforeach
                </select>

                @if($kurir->isEmpty())
                    <small class="text-danger">
                        Belum ada kurir aktif.
                    </small>
                @endif
            </div>

            <button type="submit" class="btn btn-primary"
                {{ $paket->isEmpty() || $kurir->isEmpty() ? 'disabled' : '' }}>
                Simpan Penugasan
            </button>

            <a href="{{ route('admin.penugasan.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection
