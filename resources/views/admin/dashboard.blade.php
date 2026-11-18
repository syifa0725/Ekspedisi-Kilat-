@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    <h2>Dashboard Admin</h2>
    <p>Selamat datang di Sistem Ekspedisi Kilat.</p>

    <div class="row mt-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3">
                <h5>Total Paket</h5>
                <h2>{{ $jumlahPaket }}</h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3">
                <h5>Total Pelanggan</h5>
                <h2>{{ $jumlahPelanggan }}</h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm p-3">
                <h5>Kurir Aktif</h5>
                <h2>{{ $jumlahKurir }}</h2>
            </div>
        </div>

    </div>

@endsection