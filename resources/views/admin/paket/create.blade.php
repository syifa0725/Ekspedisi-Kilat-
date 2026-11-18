
@extends('layouts.admin')

@section('title', 'Tambah Paket')

@section('content')

    <h2>Tambah Paket</h2>
    <p>Masukkan data paket yang akan dikirim.</p>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm mt-4">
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

            <form action="{{ route('admin.paket.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Pelanggan</label>
                    <select name="pelanggan_id" class="form-select" required>
                        <option value="">Pilih Pelanggan</option>

                        @foreach ($pelanggan as $data)
                            <option value="{{ $data->id }}"
                                {{ old('pelanggan_id') == $data->id ? 'selected' : '' }}>
                                {{ $data->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Penerima</label>
                    <input type="text" name="nama_penerima"
                        class="form-control"
                        value="{{ old('nama_penerima') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon Penerima</label>
                    <input type="text" name="telepon_penerima"
                        class="form-control"
                        value="{{ old('telepon_penerima') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Penerima</label>
                    <textarea name="alamat_penerima"
                        class="form-control" rows="3"
                        required>{{ old('alamat_penerima') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kota Tujuan</label>
                    <input type="text" name="kota_tujuan"
                        class="form-control"
                        value="{{ old('kota_tujuan') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Berat (kg)</label>
                    <input type="number" name="berat"
                        class="form-control" step="0.1" min="0.1"
                        value="{{ old('berat') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Layanan</label>
                    <select name="jenis_layanan" class="form-select" required>
                        <option value="Reguler"
                            {{ old('jenis_layanan', 'Reguler') == 'Reguler' ? 'selected' : '' }}>
                            Reguler
                        </option>
                        <option value="Express"
                            {{ old('jenis_layanan') == 'Express' ? 'selected' : '' }}>
                            Express
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nilai COD</label>
                    <input type="number" name="nilai_cod"
                        class="form-control" min="0"
                        value="{{ old('nilai_cod', 0) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <select name="metode_pembayaran" class="form-select" required>
                        <option value="Tunai"
                            {{ old('metode_pembayaran', 'Tunai') == 'Tunai' ? 'selected' : '' }}>
                            Tunai
                        </option>
                        <option value="Transfer"
                            {{ old('metode_pembayaran') == 'Transfer' ? 'selected' : '' }}>
                            Transfer
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Paket
                </button>

                <a href="{{ route('admin.paket.index') }}" class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>

@endsection
