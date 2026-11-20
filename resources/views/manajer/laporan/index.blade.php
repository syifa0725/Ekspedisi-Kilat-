@extends('layouts.manajer')

@section('title', 'Laporan Manajer')

@section('content')

<h3>Laporan Pengiriman</h3>
<p class="text-muted">Laporan pengiriman dan pendapatan Ekspedisi Kilat</p>

{{-- Filter Periode --}}
<div class="card shadow-sm p-3 mt-3">
    <form action="{{ route('manajer.laporan.index') }}" method="GET">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal"
                    class="form-control"
                    value="{{ $tanggalAwal }}">
            </div>

            <div class="col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir"
                    class="form-control"
                    value="{{ $tanggalAkhir }}">
            </div>

            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">
                    Tampilkan Laporan
                </button>

                <a href="{{ route('manajer.laporan.index') }}"
                    class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

{{-- Ringkasan --}}
<div class="row g-3 mt-3">

    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h6>Total Paket</h6>
            <h2>{{ $totalPaket }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h6>Total Pendapatan</h6>
            <h2>Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h2>
        </div>
    </div>

</div>

{{-- Jumlah Paket Berdasarkan Status --}}
<div class="card shadow-sm p-3 mt-4">
    <h5>Jumlah Paket Berdasarkan Status</h5>

    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Status Paket</th>
                    <th>Jumlah Paket</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporanStatus as $index => $status)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $status->status }}</td>
                        <td>{{ $status->jumlah }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">
                            Belum ada data laporan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Laporan Per Zona --}}
<div class="card shadow-sm p-3 mt-4">
    <h5>Laporan Pendapatan per Zona</h5>

    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Zona</th>
                    <th>Total Paket</th>
                    <th>Pendapatan Ongkir</th>
                    <th>Pendapatan Biaya COD</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($laporanZona as $index => $zona)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $zona->zona }}</td>
                        <td>{{ $zona->jumlah_paket }}</td>
                        <td>Rp{{ number_format($zona->total_ongkir, 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($zona->total_biaya_cod, 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($zona->total_pendapatan, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data laporan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Laporan COD --}}
<div class="card shadow-sm p-3 mt-4">
    <h5>Laporan Setoran COD per Kurir</h5>

    <div class="table-responsive mt-3">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kurir</th>
                    <th>Jumlah Paket COD</th>
                    <th>Sudah Disetorkan</th>
                    <th>Belum Disetorkan</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($laporanCod as $index => $cod)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $cod['nama_kurir'] }}</td>
                        <td>{{ $cod['jumlah_paket_cod'] }}</td>
                        <td>Rp{{ number_format($cod['sudah_disetor'], 0, ',', '.') }}</td>
                        <td>Rp{{ number_format($cod['belum_disetor'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data COD.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
